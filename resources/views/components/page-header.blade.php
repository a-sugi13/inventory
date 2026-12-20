@props(['title', 'subtitle' => null])

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">{{ $title }}</h3>
        @if ($subtitle)
            <p class="text-muted small mb-0">{{ $subtitle }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div>
            {{ $slot }}
        </div>
    @endif
</div>