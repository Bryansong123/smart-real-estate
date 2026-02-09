<div class="card mb-4 shadow-sm rounded-4 border-0">
    <div class="card-body d-flex flex-nowrap justify-content-between text-center overflow-auto">

        @php
            $overviewItems = [
                ['icon' => 'bi-cash-coin', 'label' => 'Price', 'value' => 'RM' . number_format((float) filter_var($property->price, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION)), 'color' => 'primary'],
                ['icon' => 'bi-geo-alt-fill', 'label' => 'Location', 'value' => $property->location ?? 'Unknown', 'color' => 'success'],
                ['icon' => 'bi-house-door', 'label' => 'Bedrooms', 'value' => $property->bedrooms ?? 'N/A', 'color' => 'secondary'],
                ['icon' => 'bi-droplet-half', 'label' => 'Bathrooms', 'value' => $property->bathrooms ?? 'N/A', 'color' => 'info'],
                ['icon' => 'bi-aspect-ratio', 'label' => 'Built-up', 'value' => $property->built_up ?? 'N/A', 'color' => 'warning'],
                ['icon' => 'bi-building', 'label' => 'Type', 'value' => $property->property_type ?? 'N/A', 'color' => 'dark'],
            ];
        @endphp

        @foreach ($overviewItems as $item)
            <div class="flex-shrink-0 px-3" style="width: 140px;">
                <i class="bi {{ $item['icon'] }} fs-3 text-{{ $item['color'] }}"></i>
                <div class="fw-semibold text-truncate" style="max-width: 100%;" title="{{ $item['value'] }}">
                    {{ $item['value'] }}
                </div>
                <div class="small text-muted">{{ $item['label'] }}</div>
            </div>
        @endforeach

    </div>
</div>
