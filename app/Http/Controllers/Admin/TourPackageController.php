<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\TourPackage;
use App\Support\TourPackageContentParser;
use App\Support\TourPackageListingQuery;
use App\Support\TourTrainCombo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TourPackageController extends Controller
{
    public function index()
    {
        $packages = TourPackage::query()->with('category')->latest()->paginate(20);

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.form', [
            'package' => new TourPackage,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        TourPackage::query()->create($this->validated($request));
        TourPackageListingQuery::forgetCachedOptions();

        return redirect()->route('admin.packages.index')->with('success', 'Package created.');
    }

    public function edit(TourPackage $package)
    {
        return view('admin.packages.form', [
            'package' => $package,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, TourPackage $package)
    {
        $package->update($this->validated($request, $package));
        TourPackageListingQuery::forgetCachedOptions();

        return redirect()->route('admin.packages.index')->with('success', 'Package updated.');
    }

    public function destroy(TourPackage $package)
    {
        $package->delete();
        TourPackageListingQuery::forgetCachedOptions();

        return redirect()->route('admin.packages.index')->with('success', 'Package deleted.');
    }

    private function validated(Request $request, ?TourPackage $package = null): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200|unique:tour_packages,slug,'.($package?->id ?? 'NULL'),
            'meta_title' => 'nullable|string|max:160',
            'meta_description' => 'nullable|string|max:500',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'itinerary' => 'nullable|string',
            'inclusions' => 'nullable|string',
            'exclusions' => 'nullable|string',
            'hotel_category' => 'nullable|string|max:120',
            'best_season' => 'nullable|string|max:120',
            'map_query' => 'nullable|string|max:255',
            'itinerary_days_text' => 'nullable|string',
            'addons_text' => 'nullable|string',
            'train_combo_enabled' => 'nullable|boolean',
            'train_combo_title' => 'nullable|string|max:160',
            'train_combo_from_code' => 'nullable|string|max:8',
            'train_combo_to_code' => 'nullable|string|max:8',
            'train_combo_from_label' => 'nullable|string|max:160',
            'train_combo_to_label' => 'nullable|string|max:160',
            'train_combo_class' => 'nullable|string|max:8',
            'train_combo_transfer_note' => 'nullable|string|max:500',
            'child_price_percent' => 'nullable|integer|min:0|max:100',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|max:4096',
            'remove_gallery' => 'nullable|array',
            'remove_gallery.*' => 'string|max:500',
            'duration_nights' => 'required|integer|min:0',
            'duration_days' => 'required|integer|min:0',
            'departure_city' => 'nullable|string|max:120',
            'destinations_text' => 'nullable|string',
            'price_original' => 'required|numeric|min:0',
            'price_discounted' => 'required|numeric|min:0',
            'discount_percent' => 'nullable|integer|min:0|max:100',
            'b2b_extra_discount_percent' => 'nullable|integer|min:0|max:50',
            'price_unit' => 'required|string|max:50',
            'book_advance_amount' => 'nullable|numeric|min:0',
            'is_customizable' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'section_tag' => 'nullable|string|max:50',
            'image' => 'nullable|image|max:4096',
            'valid_till' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_customizable'] = $request->boolean('is_customizable');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['discount_percent'] = (int) ($data['discount_percent'] ?? 0);
        $data['b2b_extra_discount_percent'] = $request->filled('b2b_extra_discount_percent')
            ? (int) $request->input('b2b_extra_discount_percent')
            : null;

        $data['destinations'] = collect(preg_split('/\r\n|\r|\n/', $data['destinations_text'] ?? ''))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->map(function ($line) {
                if (str_contains($line, '|')) {
                    [$name, $nights] = array_map('trim', explode('|', $line, 2));

                    return ['name' => $name, 'nights' => (int) $nights];
                }

                return ['name' => $line, 'nights' => null];
            })
            ->values()
            ->all();

        unset($data['destinations_text']);

        $data['itinerary_days'] = TourPackageContentParser::itineraryDaysFromText($data['itinerary_days_text'] ?? '');
        $data['price_addons'] = TourPackageContentParser::addonsFromText($data['addons_text'] ?? '');
        $data['child_price_percent'] = (int) ($data['child_price_percent'] ?? 70);

        $trainComboInput = [
            'train_combo_enabled' => $request->boolean('train_combo_enabled'),
            'train_combo_title' => $data['train_combo_title'] ?? '',
            'train_combo_from_code' => $data['train_combo_from_code'] ?? '',
            'train_combo_to_code' => $data['train_combo_to_code'] ?? '',
            'train_combo_from_label' => $data['train_combo_from_label'] ?? '',
            'train_combo_to_label' => $data['train_combo_to_label'] ?? '',
            'train_combo_class' => $data['train_combo_class'] ?? '',
            'train_combo_transfer_note' => $data['train_combo_transfer_note'] ?? '',
        ];
        $data['train_combo'] = TourTrainCombo::fromAdminInput($trainComboInput);

        unset(
            $data['itinerary_days_text'],
            $data['addons_text'],
            $data['gallery'],
            $data['remove_gallery'],
            $data['train_combo_enabled'],
            $data['train_combo_title'],
            $data['train_combo_from_code'],
            $data['train_combo_to_code'],
            $data['train_combo_from_label'],
            $data['train_combo_to_label'],
            $data['train_combo_class'],
            $data['train_combo_transfer_note'],
        );

        $gallery = $package?->gallery ?? [];
        if (is_array($gallery) === false) {
            $gallery = [];
        }
        $remove = $request->input('remove_gallery', []);
        if (is_array($remove) && $remove !== []) {
            $gallery = array_values(array_filter($gallery, fn ($path) => ! in_array($path, $remove, true)));
        }
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                if ($file) {
                    $gallery[] = $file->store('packages/gallery', 'public');
                }
            }
        }
        $data['gallery'] = $gallery !== [] ? $gallery : null;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('packages', 'public');
        } elseif ($package) {
            unset($data['image']);
        }

        return $data;
    }
}