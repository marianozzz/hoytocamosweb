<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;


class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = Country::withCount('provinces', 'cities')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.country.index', compact('countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.country.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:countries,name'],
            'code' => ['nullable', 'string', 'max:2', 'unique:countries,code'],
        ]);

        // Generar slug único
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);

        // Asegurar unicidad del slug (por si dos nombres generan el mismo slug)
        $original = $validated['slug'];
        $count = 1;
        while (\App\Models\Country::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $original . '-' . $count++;
        }

        Country::create($validated);

        return redirect()
            ->route('admin.countries.index')
            ->with('status', 'País creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Country $country)
    {
        $country->load(['provinces' => function ($query) {
            $query->withCount('cities')->orderBy('name');
        }]);

        return view('admin.country.show', compact('country'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Country $country)
    {
        return view('admin.country.edit', compact('country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Country $country)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:countries,name,' . $country->id],
            'code' => ['nullable', 'string', 'max:2', 'unique:countries,code,' . $country->id],
        ]);

        // Regenerar slug solo si el nombre cambió
        if ($validated['name'] !== $country->name) {
            $slug = \Illuminate\Support\Str::slug($validated['name']);
            $original = $slug;
            $count = 1;

            while (\App\Models\Country::where('slug', $slug)->where('id', '!=', $country->id)->exists()) {
                $slug = $original . '-' . $count++;
            }

            $validated['slug'] = $slug;
        }

        $country->update($validated);

        return redirect()
            ->route('admin.countries.index')
            ->with('status', 'País actualizado correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Country $country)
    {
        $country->delete();

        return redirect()
            ->route('admin.countries.index')
            ->with('status', 'País eliminado correctamente.');
    }
}
