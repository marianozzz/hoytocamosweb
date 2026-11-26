<?php

use App\Models\Media;
use Livewire\Component;

new class extends Component
{
    public $mediableId;
    public $mediableType;

    public $mediaItems = [];

    public $newType = 'embed';
    public $newTitle = '';
    public $newUrl = '';

    public function mount($mediableId = null, $mediableType = null)
    {
        $this->mediableId = $mediableId;
        $this->mediableType = $mediableType;

        if ($this->mediableId && $this->mediableType) {
            $this->loadMedia();
        }
    }

    public function loadMedia()
    {
        $this->mediaItems = Media::where('mediable_id', $this->mediableId)
            ->where('mediable_type', $this->mediableType)
            ->latest()
            ->get()
            ->map(fn ($media) => [
                'id' => $media->id,
                'type' => $media->type,
                'title' => $media->title,
                'url' => $media->url,
            ])
            ->toArray();
    }

    public function addMedia()
    {
        $this->validate([
            'newType' => ['required', 'in:audio,video,embed'],
            'newUrl' => ['required', 'string', 'max:255'],
            'newTitle' => ['nullable', 'string', 'max:255'],
        ], [
            'newUrl.required' => 'Escribe la URL de la demo.',
        ]);

        if (!$this->mediableId) {
            session()->push('pending_media', [
                'type' => $this->newType,
                'title' => $this->newTitle,
                'url' => $this->newUrl,
            ]);

            $this->mediaItems[] = [
                'id' => null,
                'type' => $this->newType,
                'title' => $this->newTitle,
                'url' => $this->newUrl,
            ];
        } else {
            Media::create([
                'mediable_id' => $this->mediableId,
                'mediable_type' => $this->mediableType,
                'type' => $this->newType,
                'title' => $this->newTitle,
                'url' => $this->newUrl,
            ]);

            $this->loadMedia();
        }

        $this->newType = 'embed';
        $this->newTitle = '';
        $this->newUrl = '';
    }

    public function removeMedia($index)
    {
        $media = $this->mediaItems[$index] ?? null;

        if (!$media) {
            return;
        }

        if (!empty($media['id'])) {
            Media::find($media['id'])?->delete();
        } else {
            $pending = session()->get('pending_media', []);

            $pending = array_values(array_filter($pending, function ($item) use ($media) {
                return !($item['url'] === $media['url'] && $item['type'] === $media['type']);
            }));

            session()->put('pending_media', $pending);
        }

        unset($this->mediaItems[$index]);
        $this->mediaItems = array_values($this->mediaItems);
    }
};
?>

<div>
    <h6 class="fw-bold mb-3">
        <i class="bi bi-collection-play me-1" style="color: var(--ht-magenta);"></i>
        Demos / multimedia
    </h6>

    {{-- Lista de demos existentes --}}
    @if (count($mediaItems) > 0)
        <div class="mb-3">
            @foreach ($mediaItems as $index => $item)
                <div class="d-flex align-items-center gap-2 mb-2 p-2 border rounded-3">
                    <i class="bi {{ $item['type'] === 'video' ? 'bi-camera-video' : ($item['type'] === 'audio' ? 'bi-music-note-beamed' : 'bi-link-45deg') }} fs-5"></i>
                    <div class="flex-grow-1 text-truncate">
                        <div class="fw-semibold small">{{ $item['title'] ?: ucfirst($item['type']) }}</div>
                        <div class="text-muted small text-truncate">{{ $item['url'] }}</div>
                    </div>
                    <button type="button" wire:click="removeMedia({{ $index }})"
                            class="btn btn-sm btn-outline-danger rounded-circle"
                            title="Eliminar">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted small mb-3">No hay demos añadidas.</p>
    @endif

    {{-- Formulario para añadir --}}
    <hr class="my-3">
    <p class="text-muted small mb-2">Añadir demo:</p>

    <div class="mb-2">
        <select wire:model="newType" class="form-select form-select-sm">
            <option value="embed">Enlace (SoundCloud, YouTube...)</option>
            <option value="audio">Audio</option>
            <option value="video">Video</option>
        </select>
        @error('newType')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-2">
        <input type="text" wire:model="newTitle" class="form-control form-control-sm"
               placeholder="Título (opcional)">
        @error('newTitle')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="row g-2">
        <div class="col-9">
            <input type="url" wire:model="newUrl" class="form-control form-control-sm"
                   placeholder="https://...">
            @error('newUrl')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-3">
            <button type="button" wire:click="addMedia" class="btn btn-sm btn-dark w-100">
                <i class="bi bi-plus-lg"></i>
            </button>
        </div>
    </div>
</div>