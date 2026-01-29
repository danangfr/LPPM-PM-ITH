@props([
    'title',
    'value',
    'color' => 'primary',
    'href' => null
])

<div class="dashboard-card h-100 fade-in-up">
    <!-- If href is provided, wrap everything in an anchor tag -->
    @if($href)
    <a href="{{ $href }}" class="text-decoration-none card-link-wrapper" style="display: block; height: 100%;">
    @endif

    <div class="card-body h-100 d-flex flex-column justify-content-center hover-scale-sm transition-all">
        <div class="row no-gutters align-items-center">
            <div class="col mr-2">
                <div class="text-sm font-weight-bold text-{{ $color }} text-uppercase mb-2" style="min-height: 40px; display: flex; align-items: center;">
                    {{ $title }}
                </div>
                <div class="h3 mb-0 font-weight-bold text-gray-800">
                    {{ $value }}
                </div>
                @if(isset($slot) && $slot->isNotEmpty())
                <div class="mt-2">
                     {{ $slot }}
                </div>
                @endif
            </div>
            <div class="col-auto">
                @if(isset($icon))
                    <i class="{{ $icon }} text-gray-300 fa-2x"></i>
                @endif
            </div>
        </div>
    </div>

    @if($href)
    </a>
    @endif
</div>

<style>
    .hover-scale-sm:hover {
        transform: translateY(-3px);
        transition: transform 0.2s ease-in-out;
    }
    .card-link-wrapper:hover .text-gray-800 {
        color: var(--bs-primary) !important; /* Optional: change number color on hover */
    }
</style>