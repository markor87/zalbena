<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PodnosiocZalbe;
use App\Models\SifarnikOrgani;
use Illuminate\Http\Request;

class PodnosiocZalbeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PodnosiocZalbe::query();

        // Search filter (word-prefix match on ime, prezime, jmbg)
        if ($request->filled('search')) {
            $this->applyPodnosilacSearch($query, (string) $request->search, false);
        }

        // Institution filter
        if ($request->has('institucija') && $request->institucija) {
            $query->where('institucija_podnosioca_zalbe', $request->institucija);
        }

        // Advanced search filters
        $advancedFilters = $request->input('advanced_filters');
        if (is_string($advancedFilters)) {
            $advancedFilters = json_decode($advancedFilters, true);
        }

        if (is_array($advancedFilters)) {
            foreach ($advancedFilters as $filter) {
                if (! isset($filter['field']) || ! isset($filter['operator'])) {
                    continue;
                }

                $this->applyAdvancedFilter(
                    $query,
                    (string) $filter['field'],
                    (string) $filter['operator'],
                    $filter['value'] ?? null
                );
            }
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'datum_unosa');
        $sortDirection = $this->sortDirection($request);

        // Allowed sortable fields
        $allowedSortFields = [
            'ime_podnosioca_zalbe',
            'prezime_podnosioca_zalbe',
            'jmbg_podnosioca_zalbe',
            'institucija_podnosioca_zalbe',
            'datum_unosa'
        ];

        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortDirection);
        } else {
            $query->orderBy('datum_unosa', 'desc');
        }

        $podnosioci = $query->paginate(10);
        return response()->json($podnosioci);
    }

    /**
     * Spisak institucija za padajucu listu u naprednoj pretrazi.
     * Izvor je sifarnik organa, isti kao na formi podnosioca zalbe.
     */
    public function institucije()
    {
        // Podrazumevano poredjenje ne poznaje srpsku azbuku (Ј bi zavrsilo pre А)
        $collator = new \Collator('sr_RS');

        $institucije = SifarnikOrgani::query()
            ->pluck('organ')
            ->sort(fn ($a, $b) => $collator->compare($a, $b))
            ->values();

        return response()->json($institucije);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ime_podnosioca_zalbe' => 'required|string|max:255',
            'prezime_podnosioca_zalbe' => 'required|string|max:255',
            'jmbg_podnosioca_zalbe' => 'nullable|string|max:13',
            'institucija_podnosioca_zalbe' => 'nullable|string|max:255',
            'napomena' => 'nullable|string',
        ]);

        foreach (['ime_podnosioca_zalbe', 'prezime_podnosioca_zalbe', 'jmbg_podnosioca_zalbe', 'institucija_podnosioca_zalbe'] as $field) {
            if (isset($validated[$field]) && is_string($validated[$field])) {
                $validated[$field] = trim($validated[$field]);
            }
        }

        $podnosilac = PodnosiocZalbe::create($validated);

        return response()->json($podnosilac, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $podnosilac = PodnosiocZalbe::findOrFail($id);
        return response()->json($podnosilac);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $podnosilac = PodnosiocZalbe::findOrFail($id);

        $validated = $request->validate([
            'ime_podnosioca_zalbe' => 'sometimes|required|string|max:255',
            'prezime_podnosioca_zalbe' => 'sometimes|required|string|max:255',
            'jmbg_podnosioca_zalbe' => 'nullable|string|max:13',
            'institucija_podnosioca_zalbe' => 'nullable|string|max:255',
            'napomena' => 'nullable|string',
        ]);

        foreach (['ime_podnosioca_zalbe', 'prezime_podnosioca_zalbe', 'jmbg_podnosioca_zalbe', 'institucija_podnosioca_zalbe'] as $field) {
            if (isset($validated[$field]) && is_string($validated[$field])) {
                $validated[$field] = trim($validated[$field]);
            }
        }

        $podnosilac->update($validated);

        return response()->json($podnosilac);
    }

    /**
     * Search for podnosioci (for v-select dropdown)
     */
    public function search(Request $request)
    {
        $query = PodnosiocZalbe::query();

        if ($request->filled('q')) {
            $this->applyPodnosilacSearch($query, (string) $request->q, true);
        }

        // Return top 50 results for dropdown
        $podnosioci = $query->orderBy('ime_podnosioca_zalbe')
                            ->orderBy('prezime_podnosioca_zalbe')
                            ->limit(50)
                            ->get();

        return response()->json($podnosioci);
    }

    /**
     * Pretraga po pocetku reci (npr. "Мина" nece vratiti "Јасмина", ali
     * "Момчило Совиљ" i "Совиљ Момчило" nalaze osobu i pored viska razmaka,
     * a hvata se i druga rec u dvojnom prezimenu).
     */
    private function applyPodnosilacSearch($query, string $search, bool $includeInstitucija = false): void
    {
        $tokens = preg_split('/\s+/u', trim($search), -1, PREG_SPLIT_NO_EMPTY);
        if (empty($tokens)) {
            return;
        }

        $query->where(function ($q) use ($tokens, $includeInstitucija) {
            foreach ($tokens as $token) {
                $q->where(function ($sub) use ($token, $includeInstitucija) {
                    $sub->whereRaw("TRIM(COALESCE(ime_podnosioca_zalbe, '')) LIKE ?", ["{$token}%"])
                        ->orWhereRaw("TRIM(COALESCE(ime_podnosioca_zalbe, '')) LIKE ?", ["% {$token}%"])
                        ->orWhereRaw("TRIM(COALESCE(prezime_podnosioca_zalbe, '')) LIKE ?", ["{$token}%"])
                        ->orWhereRaw("TRIM(COALESCE(prezime_podnosioca_zalbe, '')) LIKE ?", ["% {$token}%"])
                        ->orWhereRaw("TRIM(COALESCE(jmbg_podnosioca_zalbe, '')) LIKE ?", ["{$token}%"]);

                    if ($includeInstitucija) {
                        $sub->orWhereRaw("TRIM(COALESCE(institucija_podnosioca_zalbe, '')) LIKE ?", ["{$token}%"])
                            ->orWhereRaw("TRIM(COALESCE(institucija_podnosioca_zalbe, '')) LIKE ?", ["% {$token}%"]);
                    }
                });
            }
        });
    }

    private function applyAdvancedFilter($query, string $field, string $operator, $value): void
    {
        $allowedFields = [
            'ime_podnosioca_zalbe',
            'prezime_podnosioca_zalbe',
            'ime_i_prezime',
            'jmbg_podnosioca_zalbe',
            'institucija_podnosioca_zalbe',
            'napomena',
        ];

        if (! in_array($field, $allowedFields, true)) {
            return;
        }

        $expr = $field === 'ime_i_prezime'
            ? "CONCAT(TRIM(COALESCE(ime_podnosioca_zalbe, '')), ' ', TRIM(COALESCE(prezime_podnosioca_zalbe, '')))"
            : "TRIM(COALESCE({$field}, ''))";

        $normalized = is_string($value) ? preg_replace('/\s+/u', ' ', trim($value)) : $value;

        switch ($operator) {
            case 'equals':
                $query->whereRaw("{$expr} = ?", [$normalized]);
                break;

            case 'not_equals':
                $query->whereRaw("{$expr} != ?", [$normalized]);
                break;

            case 'contains':
                $query->whereRaw("{$expr} LIKE ?", ["%{$normalized}%"]);
                break;

            case 'starts_with':
                $query->whereRaw("{$expr} LIKE ?", ["{$normalized}%"]);
                break;

            case 'ends_with':
                $query->whereRaw("{$expr} LIKE ?", ["%{$normalized}"]);
                break;

            case 'is_null':
                if ($field === 'ime_i_prezime') {
                    $query->whereRaw("TRIM(COALESCE(ime_podnosioca_zalbe, '')) = '' AND TRIM(COALESCE(prezime_podnosioca_zalbe, '')) = ''");
                } else {
                    $query->where(function ($q) use ($field) {
                        $q->whereNull($field)
                          ->orWhereRaw("TRIM({$field}) = ''");
                    });
                }
                break;

            case 'is_not_null':
                if ($field === 'ime_i_prezime') {
                    $query->whereRaw("(TRIM(COALESCE(ime_podnosioca_zalbe, '')) != '' OR TRIM(COALESCE(prezime_podnosioca_zalbe, '')) != '')");
                } else {
                    $query->whereNotNull($field)
                          ->whereRaw("TRIM({$field}) != ''");
                }
                break;
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $podnosilac = PodnosiocZalbe::findOrFail($id);

        // Check if podnosilac has any zalbe
        $zalbeCount = \App\Models\Zalba::where('podnosioci_zalbe', $id)->count();

        if ($zalbeCount > 0) {
            return response()->json([
                'message' => "Не можете обрисати подносиоца који има {$zalbeCount} активних жалби. Прво обришите све жалбе овог подносиоца."
            ], 422); // 422 Unprocessable Entity
        }

        $podnosilac->delete();

        return response()->json(['message' => 'Подносилац успешно обрисан.']);
    }
}
