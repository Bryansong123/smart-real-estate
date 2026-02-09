{{-- Main Image and Gallery --}}
<div class="d-flex gap-4">
    {{-- Main Image Carousel --}}
    <div style="flex: 1 1 65%;">
        <div id="mainImageCarousel-{{ $property->id }}" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
            <div class="carousel-inner rounded" style="height: 400px; overflow: hidden;">
                @foreach ($property->images as $index => $image)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <img 
                            src="{{ asset('images/' . $image->image_path) }}" 
                            class="d-block w-100 h-100"
                            style="object-fit: cover; background-color: #f8f9fa; cursor: pointer;"
                            data-bs-toggle="modal"
                            data-bs-target="#imageCarouselModal-{{ $property->id }}"
                            data-slide-index="{{ $index }}"
                        >
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Gallery Thumbnails (2) --}}
    <div style="flex: 1 1 35%; display: grid; grid-template-rows: repeat(2, 1fr); gap: 10px;">
        @foreach ($property->images->slice(1, 2) as $index => $image)
            @php $realIndex = $index + 1; @endphp
            <img 
                src="{{ asset('images/' . $image->image_path) }}"
                class="img-fluid rounded shadow-sm cursor-pointer"
                style="width: 100%; height: 195px; object-fit: cover;"
                data-bs-toggle="modal"
                data-bs-target="#imageCarouselModal-{{ $property->id }}"
                data-slide-index="{{ $realIndex }}"
            >
        @endforeach
    </div>
</div>

{{-- View in 3D Button --}}
<div class="text-center mt-4">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#threeDModal">
        <i class="bi bi-box-seam me-2"></i> View in 3D
    </button>
</div>

{{-- Modal Carousel --}}
<div class="modal fade" id="imageCarouselModal-{{ $property->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-0">
                <h5 class="modal-title">Gallery</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div id="propertyImageCarousel-{{ $property->id }}" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        @foreach($property->images as $index => $image)
                            <button type="button" data-bs-target="#propertyImageCarousel-{{ $property->id }}" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}"></button>
                        @endforeach
                    </div>
                    <div class="carousel-inner">
                        @foreach($property->images as $index => $image)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="position-relative" style="height: 600px;">
                                    <img src="{{ asset('images/' . $image->image_path) }}" class="d-block w-100 h-100" style="object-fit: cover;" alt="Property Image">
                                    <div class="position-absolute bottom-0 w-100 bg-dark bg-opacity-50 p-3">
                                        <h5>{{ $property->title }}</h5>
                                        <small>{{ $property->location }} • RM {{ number_format($property->price, 0) }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#propertyImageCarousel-{{ $property->id }}" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#propertyImageCarousel-{{ $property->id }}" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 3D Modal --}}
<div class="modal fade" id="threeDModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-0">
                <h5 class="modal-title"><i class="bi bi-cube me-2"></i>3D Property Viewer</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 position-relative">
                <a-scene embedded background="color: #000000" style="width: 100%; height: 100vh;">
                    <a-entity light="type: ambient; intensity: 1.2"></a-entity>
                    <a-entity light="type: directional; intensity: 0.8" position="0 4 4"></a-entity>
                    <a-plane position="0 0 0" rotation="-90 0 0" width="50" height="50" color="#f9f9f9" shadow></a-plane>

                    @foreach ($property->images as $index => $image)
                        <a-plane 
                            id="plane-{{ $index }}" 
                            src="{{ asset('images/' . $image->image_path) }}"
                            position="0 2 -6" width="12" height="10"
                            visible="{{ $index === 0 ? 'true' : 'false' }}"
                            material="shader: flat"
                        ></a-plane>
                    @endforeach

                    <a-entity id="rig" position="0 2 8">
                        <a-camera orbit-controls="target: 0 2 -6; enableDamping: true; dampingFactor: 0.125; rotateSpeed: 0.2;"></a-camera>
                    </a-entity>
                </a-scene>

                {{-- Navigation Bar --}}
                <div class="position-absolute bottom-0 w-100 bg-dark bg-opacity-75 text-center py-3 d-flex justify-content-center align-items-center gap-3">
                    <button class="btn btn-outline-light" onclick="prev3DImage()">← Prev</button>
                    <button class="btn btn-outline-light" onclick="next3DImage()">Next →</button>
                    <div id="caption" class="small">Image 1 of {{ count($property->images) }}</div>
                    <button class="btn btn-outline-light ms-auto me-3" onclick="toggleFullscreen()">⛶ Fullscreen</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://aframe.io/releases/1.4.2/aframe.min.js"></script>
<script src="https://unpkg.com/aframe-orbit-controls-component@1.4.0/dist/aframe-orbit-controls-component.min.js"></script>
<script>
    let index = 0;
    const total = {{ count($property->images) }};

    function update3DView() {
        for (let i = 0; i < total; i++) {
            const plane = document.querySelector(`#plane-${i}`);
            if (plane) plane.setAttribute('visible', i === index);
        }
        const caption = document.getElementById('caption');
        if (caption) caption.textContent = `Image ${index + 1} of ${total}`;
    }

    function prev3DImage() {
        index = (index - 1 + total) % total;
        update3DView();
    }

    function next3DImage() {
        index = (index + 1) % total;
        update3DView();
    }

    function toggleFullscreen() {
        const el = document.querySelector('#threeDModal .modal-content');
        if (!document.fullscreenElement) {
            el.requestFullscreen().catch(err => console.error(err));
        } else {
            document.exitFullscreen();
        }
    }

    document.getElementById('threeDModal').addEventListener('shown.bs.modal', function () {
        const scene = document.querySelector('a-scene');
        if (scene && scene.hasLoaded) {
            scene.emit('repaint');
        } else {
            scene.addEventListener('loaded', () => scene.emit('repaint'));
        }
        update3DView();
    });

    document.getElementById('threeDModal').addEventListener('hidden.bs.modal', function () {
        index = 0;
        update3DView();
    });

    // Modal Image Slide Sync
    document.addEventListener('DOMContentLoaded', () => {
        const modalEl = document.getElementById('imageCarouselModal-{{ $property->id }}');
        let slideToIndex = 0;
        if (modalEl) {
            modalEl.addEventListener('show.bs.modal', event => {
                const trigger = event.relatedTarget;
                if (trigger?.hasAttribute('data-slide-index')) {
                    slideToIndex = parseInt(trigger.getAttribute('data-slide-index'));
                }
            });
            modalEl.addEventListener('shown.bs.modal', () => {
                const carouselEl = document.getElementById('propertyImageCarousel-{{ $property->id }}');
                if (carouselEl) {
                    const carousel = bootstrap.Carousel.getOrCreateInstance(carouselEl);
                    carousel.to(slideToIndex);
                }
            });
        }
    });
</script>
@endpush
