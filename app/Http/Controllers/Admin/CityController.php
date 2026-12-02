<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\Country;
use App\Models\Province;


class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = City::with('province.country')
            ->orderBy('name');

        // Filtro por provincia
        if ($request->filled('province_id')) {
            $query->where('province_id', $request->province_id);
        }

        // Filtro por país (a través de la provincia)
        if ($request->filled('country_id')) {
            $query->whereHas('province', function ($q) use ($request) {
                $q->where('country_id', $request->country_id);
            });
        }

        $cities = $query->paginate(20)->withQueryString();

        $countries = Country::orderBy('name')->get();
        $provinces = $request->filled('country_id')
            ? Province::where('country_id', $request->country_id)->orderBy('name')->get()
            : Province::with('country')->orderBy('name')->get();

        return view('admin.city.index', compact('cities', 'countries', 'provinces'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $countries = Country::orderBy('name')->get();

        // Provincia preseleccionada (si venimos desde el detalle de una provincia)
        $selectedProvince = $request->province_id;

        // Provincias iniciales: las del país de la provincia preseleccionada, o todas
        $selectedProvinceModel = $selectedProvince ? Province::find($selectedProvince) : null;

        $provinces = $selectedProvinceModel
            ? Province::where('country_id', $selectedProvinceModel->country_id)->orderBy('name')->get()
            : collect();

        $selectedCountry = $selectedProvinceModel?->country_id;

        return view('admin.city.create', compact(
            'countries',
            'provinces',
            'selectedCountry',
            'selectedProvince'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'province_id' => ['required', 'integer', 'exists:provinces,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('cities', 'name')
                    ->where('province_id', $request->province_id),
            ],
        ]);

        // Verificar que la provincia pertenezca al país seleccionado
        $provinceBelongsToCountry = Province::where('id', $validated['province_id'])
            ->where('country_id', $validated['country_id'])
            ->exists();

        if (!$provinceBelongsToCountry) {
            return back()
                ->withErrors(['province_id' => 'La provincia seleccionada no pertenece al país.'])
                ->withInput();
        }

        // country_id no está en la tabla cities; solo se usa para validar la provincia
        City::create([
            'province_id' => $validated['province_id'],
            'name' => $validated['name'],
        ]);

        return redirect()
            ->route('admin.cities.index')
            ->with('status', 'Ciudad creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(City $city)
    {
        $city->load('province.country');

        return view('admin.city.show', compact('city'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(City $city)
    {
        $countries = Country::orderBy('name')->get();
        $provinces = Province::where('country_id', $city->province->country_id)
            ->orderBy('name')
            ->get();

        $selectedCountry = $city->province->country_id;

        return view('admin.city.edit', compact('city', 'countries', 'provinces', 'selectedCountry'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, City $city)
    {
        $validated = $request->validate([
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'province_id' => ['required', 'integer', 'exists:provinces,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('cities', 'name')
                    ->where('province_id', $request->province_id)
                    ->ignore($city->id),
            ],
        ]);

        // Verificar que la provincia pertenezca al país seleccionado
        $provinceBelongsToCountry = Province::where('id', $validated['province_id'])
            ->where('country_id', $validated['country_id'])
            ->exists();

        if (!$provinceBelongsToCountry) {
            return back()
                ->withErrors(['province_id' => 'La provincia seleccionada no pertenece al país.'])
                ->withInput();
        }

        // Actualizar solo los campos de la tabla cities
        $city->update([
            'province_id' => $validated['province_id'],
            'name' => $validated['name'],
        ]);

        return redirect()
            ->route('admin.cities.index')
            ->with('status', 'Ciudad actualizada correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city)
    {
        $city->delete();

        return redirect()
            ->route('admin.cities.index')
            ->with('status', 'Ciudad eliminada correctamente.');
    }
}
