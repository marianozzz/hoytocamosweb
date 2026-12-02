@extends('layouts.admin')

@section('title', 'Editar ciudad — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Editar ciudad</h1>
            <p class="text-muted mb-0">Modifica los datos de la ciudad.</p>
        </div>
        <a href="{{ route('admin.cities.show', $city) }}" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left me-1"></i> Volver al detalle
        </a>
    </div>

    {{-- Errores generales --}}
    @if ($errors->any())
        <div class="alert alert-danger rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Revisa los campos marcados en rojo.
        </div>
    @endif

    {{-- Mensaje de éxito --}}
    @if (session('status'))
        <div class="alert alert-success rounded-3" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.cities.update', $city) }}">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        {{-- País --}}
                        <div class="mb-3">
                            <label for="country_id" class="form-label fw-semibold">País</label>
                            <select id="country_id" name="country_id"
                                    class="form-select @error('country_id') is-invalid @enderror"
                                    required>
                                <option value="">Selecciona un país</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}"
                                        {{ old('country_id', $selectedCountry) == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('country_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Provincia --}}
                        <div class="mb-3">
                            <label for="province_id" class="form-label fw-semibold">Provincia</label>
                            <select id="province_id" name="province_id"
                                    class="form-select @error('province_id') is-invalid @enderror"
                                    required>
                                <option value="">Selecciona una provincia</option>
                                @foreach ($provinces as $province)
                                    <option value="{{ $province->id }}"
                                        {{ old('province_id', $city->province_id) == $province->id ? 'selected' : '' }}>
                                        {{ $province->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('province_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Las provincias se filtran según el país seleccionado.</div>
                        </div>

                        {{-- Nombre --}}
                        <div class="mb-0">
                            <label for="name" class="form-label fw-semibold">Nombre de la ciudad</label>
                            <input type="text" id="name" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $city->name) }}"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- Columna lateral --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-info-circle me-1" style="color: var(--ht-cyan);"></i>
                            Información
                        </h6>
                        <ul class="list-unstyled small mb-0">
                            <li class="d-flex justify-content-between mb-2">
                                <span class="text-muted">ID</span>
                                <span class="fw-semibold">#{{ $city->id }}</span>
                            </li>
                            <li class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Provincia</span>
                                <span class="fw-semibold">{{ $city->province->name }}</span>
                            </li>
                            <li class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Creado</span>
                                <span class="fw-semibold">{{ $city->created_at->format('d/m/Y H:i') }}</span>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span class="text-muted">Actualizado</span>
                                <span class="fw-semibold">{{ $city->updated_at->format('d/m/Y H:i') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Botones --}}
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark rounded-pill">
                        <i class="bi bi-check-lg me-1"></i> Guardar cambios
                    </button>
                    <a href="{{ route('admin.cities.index') }}" class="btn btn-outline-secondary rounded-pill">
                        Cancelar
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Todas las provincias, con su country_id, para filtrar en cliente
    const allProvinces = @json(
        \App\Models\Province::orderBy('name')->get(['id', 'name', 'country_id'])
    );

    const countrySelect = document.getElementById('country_id');
    const provinceSelect = document.getElementById('province_id');
    const selectedProvince = "{{ old('province_id', $city->province_id) }}";

    function populateProvinces(countryId, keepSelection = null) {
        provinceSelect.innerHTML = '<option value="">Selecciona una provincia</option>';

        if (!countryId) {
            return;
        }

        const filtered = allProvinces.filter(p => String(p.country_id) === String(countryId));

        filtered.forEach(p => {
            const option = document.createElement('option');
            option.value = p.id;
            option.textContent = p.name;
            if (keepSelection && String(p.id) === String(keepSelection)) {
                option.selected = true;
            }
            provinceSelect.appendChild(option);
        });
    }

    // Inicializar al cargar (el país ya viene seleccionado)
    if (countrySelect.value) {
        populateProvinces(countrySelect.value, selectedProvince);
    }

    // Al cambiar el país, recargar provincias
    countrySelect.addEventListener('change', function () {
        populateProvinces(this.value);
    });
});
</script>
@endpush