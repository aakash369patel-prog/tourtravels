<?php

namespace App\Http\Controllers;

use App\Exceptions\IrctcApiException;
use App\Models\TourPackage;
use App\Support\SeoMeta;
use App\Support\TourTrainCombo;
use App\Services\IndianRailwayStationDirectory;
use App\Services\IrctcRapidApiService;
use App\Services\QrailApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainController extends Controller
{
    public function __construct(
        private readonly IrctcRapidApiService $irctc,
        private readonly QrailApiService $qrail,
        private readonly IndianRailwayStationDirectory $stationDirectory,
    ) {}

    public function index(Request $request): View
    {
        $search = $this->validatedSearch($request, required: false);

        $linkedPackage = null;
        $trainCombo = null;
        if ($request->filled('package')) {
            $linkedPackage = TourPackage::query()
                ->where('slug', $request->string('package')->toString())
                ->where('is_active', true)
                ->first();
            if ($linkedPackage) {
                $trainCombo = TourTrainCombo::forPackage($linkedPackage);
                if ($trainCombo !== null) {
                    $search = $this->mergeComboIntoSearch($search, $trainCombo);
                }
            }
        }

        $trains = [];
        $apiError = null;

        if ($this->hasSearch($search)) {
            try {
                $trains = $this->qrail->trainsBetweenStations(
                    $search['from_code'],
                    $search['to_code'],
                    $search['journey_date'],
                );

                if ($search['train_class'] !== '') {
                    $trains = array_values(array_filter($trains, function (array $train) use ($search) {
                        $classes = $train['classes'] ?? [];
                        if (! is_array($classes) || $classes === []) {
                            return true;
                        }

                        return in_array($search['train_class'], $classes, true);
                    }));
                }
            } catch (IrctcApiException $e) {
                $apiError = $e->getMessage();
            }
        }

        return view('trains.index', [
            'search' => $search,
            'trains' => $trains,
            'apiError' => $apiError,
            'quotas' => $this->qrail->quotaOptions(),
            'classOptions' => $this->qrail->commonTravelClasses(),
            'apiConfigured' => $this->qrail->isConfigured(),
            'linkedPackage' => $linkedPackage,
            'trainCombo' => $trainCombo,
            'seo' => SeoMeta::forTrains(),
        ]);
    }

    public function show(Request $request, string $trainNo): View
    {
        $validated = $request->validate([
            'from_code' => 'required|string|min:2|max:8|regex:/^[A-Za-z0-9\-]+$/',
            'to_code' => 'required|string|min:2|max:8|regex:/^[A-Za-z0-9\-]+$/',
            'journey_date' => 'required|date|after_or_equal:today',
            'from_label' => 'nullable|string|max:160',
            'to_label' => 'nullable|string|max:160',
            'quota' => 'nullable|string|in:GN,TQ,PT,LD',
        ]);

        $quota = $validated['quota'] ?? 'GN';
        $schedule = null;
        $classes = [];
        $availability = [];
        $fares = [];
        $apiError = null;
        $liveStatus = null;

        try {
            $schedule = $this->irctc->getTrainSchedule($trainNo);
            $classes = $this->irctc->getTrainClasses($trainNo);

            $classCodes = $this->resolveClassCodes($classes);

            foreach ($classCodes as $code) {
                try {
                    $availability[$code] = $this->irctc->checkSeatAvailability(
                        $trainNo,
                        $validated['from_code'],
                        $validated['to_code'],
                        $validated['journey_date'],
                        $code,
                        $quota,
                    );
                } catch (IrctcApiException $e) {
                    $availability[$code] = ['error' => $e->getMessage()];
                }

                try {
                    $fares[$code] = $this->irctc->getFare(
                        $trainNo,
                        $validated['from_code'],
                        $validated['to_code'],
                        $validated['journey_date'],
                        $code,
                        $quota,
                    );
                } catch (IrctcApiException) {
                    // fare optional per class
                }
            }

            try {
                $liveStatus = $this->irctc->liveTrainStatus($trainNo);
            } catch (IrctcApiException) {
                // optional
            }
        } catch (IrctcApiException $e) {
            $apiError = $e->getMessage();
        }

        return view('trains.show', [
            'trainNo' => $trainNo,
            'context' => $validated,
            'quota' => $quota,
            'schedule' => $schedule,
            'classes' => $classes,
            'availability' => $availability,
            'fares' => $fares,
            'liveStatus' => $liveStatus,
            'apiError' => $apiError,
            'classLabels' => $this->irctc->commonTravelClasses(),
            'seo' => SeoMeta::simple(
                "Train {$trainNo} — availability & fares | ".config('app.name'),
                "Live seat availability, fare, and schedule for train {$trainNo}.",
                url()->current(),
            ),
        ]);
    }

    public function pnr(Request $request): View
    {
        $pnr = (string) $request->query('pnr', '');
        $result = null;
        $apiError = null;

        if ($pnr !== '' && preg_match('/^\d{10}$/', $pnr)) {
            try {
                $result = $this->irctc->getPnrStatus($pnr);
            } catch (IrctcApiException $e) {
                $apiError = $e->getMessage();
            }
        }

        return view('trains.pnr', [
            'pnr' => $pnr,
            'result' => $result,
            'apiError' => $apiError,
            'apiConfigured' => $this->irctc->isConfigured(),
            'seo' => SeoMeta::simple(
                'PNR Status Check | '.config('app.name'),
                'Check Indian Railways PNR status for your booking — boarding, coach, and berth details.',
                route('trains.pnr'),
            ),
        ]);
    }

    public function stations(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));
        if (strlen($query) < 2) {
            return response()->json(['data' => []]);
        }

        if ($this->stationDirectory->isAvailable()) {
            return response()->json([
                'data' => $this->stationDirectory->search($query, 12),
            ]);
        }

        return response()->json(['data' => []]);
    }

  private function validatedSearch(Request $request, bool $required): array
    {
        $rules = [
            'from_code' => ($required ? 'required' : 'nullable').'|string|min:2|max:8|regex:/^[A-Za-z0-9\-]+$/',
            'to_code' => ($required ? 'required' : 'nullable').'|string|min:2|max:8|regex:/^[A-Za-z0-9\-]+$/',
            'from_label' => 'nullable|string|max:160',
            'to_label' => 'nullable|string|max:160',
            'journey_date' => ($required ? 'required' : 'nullable').'|date|after_or_equal:today',
            'quota' => 'nullable|string|in:GN,TQ,PT,LD',
            'train_class' => 'nullable|string|max:4',
        ];

        $data = $request->validate($rules);

        return [
            'from_code' => strtoupper((string) ($data['from_code'] ?? '')),
            'to_code' => strtoupper((string) ($data['to_code'] ?? '')),
            'from_label' => (string) ($data['from_label'] ?? ''),
            'to_label' => (string) ($data['to_label'] ?? ''),
            'journey_date' => (string) ($data['journey_date'] ?? ''),
            'quota' => (string) ($data['quota'] ?? 'GN'),
            'train_class' => (string) ($data['train_class'] ?? ''),
        ];
    }

    private function hasSearch(array $search): bool
    {
        return $search['from_code'] !== ''
            && $search['to_code'] !== ''
            && $search['journey_date'] !== '';
    }

    /**
     * @param  array<string, string>  $search
     * @param  array<string, mixed>  $combo
     * @return array<string, string>
     */
    private function mergeComboIntoSearch(array $search, array $combo): array
    {
        foreach (['from_code', 'to_code', 'from_label', 'to_label', 'train_class'] as $key) {
            if ($search[$key] === '' && ! empty($combo[$key])) {
                $search[$key] = (string) $combo[$key];
            }
        }

        return $search;
    }

    /**
     * @param  array<int, mixed>  $classes
     * @return array<int, string>
     */
    private function resolveClassCodes(array $classes): array
    {
        if ($classes === []) {
            return array_keys($this->irctc->commonTravelClasses());
        }

        $codes = [];
        foreach ($classes as $item) {
            if (is_string($item)) {
                $codes[] = $item;

                continue;
            }
            if (is_array($item)) {
                $code = $item['class'] ?? $item['classType'] ?? $item['code'] ?? null;
                if (is_string($code) && $code !== '') {
                    $codes[] = $code;
                }
            }
        }

        $codes = array_values(array_unique(array_filter($codes)));

        if ($codes === []) {
            $codes = array_keys($this->irctc->commonTravelClasses());
        }

        return array_slice($codes, 0, 5);
    }
}