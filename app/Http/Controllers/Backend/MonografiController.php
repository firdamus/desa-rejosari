<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Monografi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MonografiController extends Controller
{
    public function edit(): View
    {
        $kependudukan = Monografi::where('section', 'kependudukan')->first()?->data ?? [];
        $sosialEkonomi = Monografi::where('section', 'sosial_ekonomi')->first()?->data ?? [];
        $sarana = Monografi::where('section', 'sarana_prasarana')->first()?->data ?? [];

        return view('backend.monografi.edit', compact('kependudukan', 'sosialEkonomi', 'sarana'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'totalPopulation' => ['required', 'integer', 'min:0'],
            'totalKK' => ['required', 'integer', 'min:0'],
            'maleCount' => ['required', 'integer', 'min:0'],
            'femaleCount' => ['required', 'integer', 'min:0'],
            'areaSize' => ['required', 'string', 'max:100'],

            'ageGroups' => ['nullable', 'array'],
            'ageGroups.*.name' => ['required_with:ageGroups', 'string', 'max:120'],
            'ageGroups.*.value' => ['required_with:ageGroups', 'integer', 'min:0'],

            'religions' => ['nullable', 'array'],
            'religions.*.name' => ['required_with:religions', 'string', 'max:120'],
            'religions.*.value' => ['required_with:religions', 'integer', 'min:0'],

            'dusunDistribution' => ['nullable', 'array'],
            'dusunDistribution.*.name' => ['required_with:dusunDistribution', 'string', 'max:120'],
            'dusunDistribution.*.populasi' => ['required_with:dusunDistribution', 'integer', 'min:0'],
            'dusunDistribution.*.kk' => ['required_with:dusunDistribution', 'integer', 'min:0'],

            'jobDistribution' => ['nullable', 'array'],
            'jobDistribution.*.name' => ['required_with:jobDistribution', 'string', 'max:120'],
            'jobDistribution.*.value' => ['required_with:jobDistribution', 'integer', 'min:0'],

            'educationDistribution' => ['nullable', 'array'],
            'educationDistribution.*.name' => ['required_with:educationDistribution', 'string', 'max:120'],
            'educationDistribution.*.value' => ['required_with:educationDistribution', 'integer', 'min:0'],

            'healthWorkers' => ['nullable', 'array'],
            'healthWorkers.*.role' => ['required_with:healthWorkers', 'string', 'max:120'],
            'healthWorkers.*.count' => ['required_with:healthWorkers', 'integer', 'min:0'],
            'healthWorkers.*.status' => ['required_with:healthWorkers', 'string', 'max:120'],

            'areaUsage' => ['nullable', 'array'],
            'areaUsage.*.type' => ['required_with:areaUsage', 'string', 'max:120'],
            'areaUsage.*.size' => ['required_with:areaUsage', 'string', 'max:60'],

            'schools' => ['nullable', 'array'],
            'schools.*.name' => ['required_with:schools', 'string', 'max:150'],
            'schools.*.type' => ['required_with:schools', 'string', 'max:120'],
            'schools.*.qty' => ['required_with:schools', 'integer', 'min:0'],

            'healthFacilities' => ['nullable', 'array'],
            'healthFacilities.*.name' => ['required_with:healthFacilities', 'string', 'max:150'],
            'healthFacilities.*.type' => ['required_with:healthFacilities', 'string', 'max:120'],
            'healthFacilities.*.qty' => ['required_with:healthFacilities', 'integer', 'min:0'],

            'publicFacilities' => ['nullable', 'array'],
            'publicFacilities.*.name' => ['required_with:publicFacilities', 'string', 'max:150'],
            'publicFacilities.*.category' => ['required_with:publicFacilities', 'string', 'max:80'],
            'publicFacilities.*.desc' => ['required_with:publicFacilities', 'string', 'max:300'],
            'publicFacilities.*.status' => ['nullable', 'string', 'max:80'],
        ]);

        $totalPop = (int) $validated['totalPopulation'];
        $male = (int) $validated['maleCount'];
        $female = (int) $validated['femaleCount'];

        if (($male + $female) !== $totalPop) {
            return back()
                ->withInput()
                ->withErrors([
                    'totalPopulation' => "Jumlah Laki-Laki ({$male}) + Perempuan ({$female}) = ".($male + $female)." harus sama dengan Total Penduduk ({$totalPop}).",
                ]);
        }

        $existingKep = Monografi::where('section', 'kependudukan')->first()?->data ?? [];
        $existingSos = Monografi::where('section', 'sosial_ekonomi')->first()?->data ?? [];
        $existingSar = Monografi::where('section', 'sarana_prasarana')->first()?->data ?? [];

        $kepData = [
            'totalPopulation' => $totalPop,
            'totalKK' => (int) $validated['totalKK'],
            'maleCount' => $male,
            'femaleCount' => $female,
            'ageGroups' => $request->has('ageGroups')
                ? $this->cleanNameValueRows($validated['ageGroups'] ?? [])
                : ($existingKep['ageGroups'] ?? []),
            'religions' => $request->has('religions')
                ? $this->cleanNameValueRows($validated['religions'] ?? [])
                : ($existingKep['religions'] ?? []),
        ];

        Monografi::updateOrCreate(
            ['section' => 'kependudukan'],
            ['data' => $kepData]
        );

        $sosData = [
            'dusunDistribution' => $request->has('dusunDistribution')
                ? collect($validated['dusunDistribution'] ?? [])
                    ->filter(fn ($row) => trim((string) ($row['name'] ?? '')) !== '')
                    ->map(fn ($row) => [
                        'name' => trim((string) $row['name']),
                        'populasi' => (int) ($row['populasi'] ?? 0),
                        'kk' => (int) ($row['kk'] ?? 0),
                    ])
                    ->values()
                    ->all()
                : ($existingSos['dusunDistribution'] ?? []),
            'jobDistribution' => $request->has('jobDistribution')
                ? $this->cleanNameValueRows($validated['jobDistribution'] ?? [])
                : ($existingSos['jobDistribution'] ?? []),
            'educationDistribution' => $request->has('educationDistribution')
                ? $this->cleanNameValueRows($validated['educationDistribution'] ?? [])
                : ($existingSos['educationDistribution'] ?? []),
            'healthWorkers' => $request->has('healthWorkers')
                ? collect($validated['healthWorkers'] ?? [])
                    ->filter(fn ($row) => trim((string) ($row['role'] ?? '')) !== '')
                    ->map(fn ($row) => [
                        'role' => trim((string) $row['role']),
                        'count' => (int) ($row['count'] ?? 0),
                        'status' => trim((string) ($row['status'] ?? 'Aktif')),
                    ])
                    ->values()
                    ->all()
                : ($existingSos['healthWorkers'] ?? []),
        ];

        Monografi::updateOrCreate(
            ['section' => 'sosial_ekonomi'],
            ['data' => $sosData]
        );

        $sarData = [
            'areaSize' => trim((string) $validated['areaSize']),
            'areaUsage' => $request->has('areaUsage')
                ? collect($validated['areaUsage'] ?? [])
                    ->filter(fn ($row) => trim((string) ($row['type'] ?? '')) !== '')
                    ->map(fn ($row) => [
                        'type' => trim((string) $row['type']),
                        'size' => trim((string) ($row['size'] ?? '')),
                    ])
                    ->values()
                    ->all()
                : ($existingSar['areaUsage'] ?? []),
            'schools' => $request->has('schools')
                ? collect($validated['schools'] ?? [])
                    ->filter(fn ($row) => trim((string) ($row['name'] ?? '')) !== '')
                    ->map(fn ($row) => [
                        'name' => trim((string) $row['name']),
                        'type' => trim((string) ($row['type'] ?? '')),
                        'qty' => (int) ($row['qty'] ?? 0),
                    ])
                    ->values()
                    ->all()
                : ($existingSar['schools'] ?? []),
            'healthFacilities' => $request->has('healthFacilities')
                ? collect($validated['healthFacilities'] ?? [])
                    ->filter(fn ($row) => trim((string) ($row['name'] ?? '')) !== '')
                    ->map(fn ($row) => [
                        'name' => trim((string) $row['name']),
                        'type' => trim((string) ($row['type'] ?? '')),
                        'qty' => (int) ($row['qty'] ?? 0),
                    ])
                    ->values()
                    ->all()
                : ($existingSar['healthFacilities'] ?? []),
            'publicFacilities' => $request->has('publicFacilities')
                ? collect($validated['publicFacilities'] ?? [])
                    ->filter(fn ($row) => trim((string) ($row['name'] ?? '')) !== '')
                    ->map(fn ($row) => [
                        'name' => trim((string) $row['name']),
                        'category' => trim((string) ($row['category'] ?? 'Umum')),
                        'desc' => trim((string) ($row['desc'] ?? '')),
                        'status' => trim((string) ($row['status'] ?? 'Aktif & Beroperasi')) ?: 'Aktif & Beroperasi',
                    ])
                    ->values()
                    ->all()
                : ($existingSar['publicFacilities'] ?? []),
        ];

        Monografi::updateOrCreate(
            ['section' => 'sarana_prasarana'],
            ['data' => $sarData]
        );

        return back()->with('success', 'Seluruh data monografi desa berhasil diperbarui.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<int, array{name: string, value: int}>
     */
    private function cleanNameValueRows(array $rows): array
    {
        return collect($rows)
            ->filter(fn ($row) => trim((string) ($row['name'] ?? '')) !== '')
            ->map(fn ($row) => [
                'name' => trim((string) $row['name']),
                'value' => (int) ($row['value'] ?? 0),
            ])
            ->values()
            ->all();
    }
}
