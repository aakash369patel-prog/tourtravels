<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgentPackageRate;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AgentController extends Controller
{
    public function index()
    {
        $agents = User::query()
            ->where('is_agent', true)
            ->orderBy('agency_name')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.agents.index', compact('agents'));
    }

    public function create()
    {
        return view('admin.agents.form', [
            'agent' => new User(['is_agent' => true, 'agent_is_active' => true]),
            'packages' => TourPackage::query()->where('is_active', true)->orderBy('title')->get(['id', 'title']),
            'overrides' => collect(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['is_admin'] = false;
        $data['is_agent'] = true;

        $agent = User::query()->create($data);
        $this->syncOverrides($agent, $request->input('net_rates', []));

        return redirect()->route('admin.agents.index')->with('success', 'Agent created.');
    }

    public function edit(User $agent)
    {
        abort_unless($agent->is_agent, 404);

        $overrides = AgentPackageRate::query()
            ->where('user_id', $agent->id)
            ->pluck('net_unit_price', 'tour_package_id');

        return view('admin.agents.form', [
            'agent' => $agent,
            'packages' => TourPackage::query()->where('is_active', true)->orderBy('title')->get(['id', 'title']),
            'overrides' => $overrides,
        ]);
    }

    public function update(Request $request, User $agent)
    {
        abort_unless($agent->is_agent, 404);

        $data = $this->validated($request, $agent);
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $agent->update($data);
        $this->syncOverrides($agent, $request->input('net_rates', []));

        return redirect()->route('admin.agents.index')->with('success', 'Agent updated.');
    }

    public function destroy(User $agent)
    {
        abort_unless($agent->is_agent, 404);
        $agent->delete();

        return redirect()->route('admin.agents.index')->with('success', 'Agent removed.');
    }

    private function validated(Request $request, ?User $agent = null): array
    {
        $rules = [
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($agent?->id)],
            'phone' => 'nullable|string|max:20',
            'agency_name' => 'required|string|max:160',
            'agent_code' => [
                'nullable',
                'string',
                'max:24',
                Rule::unique('users', 'agent_code')->ignore($agent?->id),
            ],
            'commission_percent' => 'nullable|numeric|min:0|max:100',
            'agent_is_active' => 'nullable|boolean',
            'password' => $agent ? ['nullable', 'confirmed', Password::defaults()] : ['required', 'confirmed', Password::defaults()],
        ];

        $data = $request->validate($rules);
        $data['agent_is_active'] = $request->boolean('agent_is_active', true);
        $data['commission_percent'] = isset($data['commission_percent']) ? (float) $data['commission_percent'] : null;

        if (empty($data['agent_code'])) {
            $data['agent_code'] = strtoupper(Str::random(8));
        } else {
            $data['agent_code'] = strtoupper(preg_replace('/\s+/', '', $data['agent_code']) ?? '');
        }

        return $data;
    }

    /**
     * @param  array<int|string, mixed>  $netRates
     */
    private function syncOverrides(User $agent, array $netRates): void
    {
        foreach ($netRates as $packageId => $price) {
            $packageId = (int) $packageId;
            if ($packageId < 1) {
                continue;
            }

            if ($price === null || $price === '' || (float) $price <= 0) {
                AgentPackageRate::query()
                    ->where('user_id', $agent->id)
                    ->where('tour_package_id', $packageId)
                    ->delete();

                continue;
            }

            AgentPackageRate::query()->updateOrCreate(
                ['user_id' => $agent->id, 'tour_package_id' => $packageId],
                ['net_unit_price' => round((float) $price, 2)],
            );
        }
    }
}