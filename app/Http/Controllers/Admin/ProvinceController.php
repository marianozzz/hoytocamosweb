<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Province;
use App\Models\Country;


class ProvinceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Province::with('country')
            ->withCount('cities')
            ->orderBy('name');

        // Filtro opcional por país
        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        $provinces = $query->paginate(15)->withQueryString();
        $countries = Country::orderBy('name')->get();

        return view('admin.province.index', compact('provinces', 'countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $countries = Country::orderBy('name')->get();
        $selectedCountry = $request->country_id;

        return view('admin.province.create', compact('countries', 'selectedCountry'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('provinces', 'name')
                    ->where('country_id', $request->country_id),
            ],
        ]);

        Province::create($validated);

        return redirect()
            ->route('admin.provinces.index')
            ->with('status', 'Provincia creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Province $province)
    {
        $province->load(['country', 'cities' => function ($query) {
            $query->orderBy('name');
        }]);

        return view('admin.province.show', compact('province'));
    }

    /**
     * Show the form for editing the specified resource.
        */
    public function edit(Province $province)
    {
        $countries = Country::orderBy('name')->get();

        return view('admin.province.edit', compact('province', 'countries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Province $province)
    {
        $validated = $request->validate([
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('provinces', 'name')
                    ->where('country_id', $request->country_id)
                    ->ignore($province->id),
            ],
        ]);

        $province->update($validated);

        return redirect()
            ->route('admin.provinces.index')
            ->with('status', 'Provincia actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Province $province)
    {
        $province->delete();

        return redirect()
            ->route('admin.provinces.index')
            ->with('status', 'Provincia eliminada correctamente.');
    }
}
