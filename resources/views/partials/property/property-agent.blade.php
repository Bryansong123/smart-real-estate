@if(!empty($property->agent_name))
    <div class="card shadow-sm mb-4 p-3">
        <div class="d-flex align-items-center gap-3 mb-3">
            <img 
                src="{{ asset('images/' . ($property->agent_profile ?? 'placeholder.png')) }}" 
                class="rounded-circle border border-2" 
                width="70" height="70" alt="Agent">
            <h6 class="fw-semibold mb-0">{{ $property->agent_name }}</h6>
        </div>

        @if(!empty($property->contact_number))
            <a href="tel:{{ $property->contact_number }}" class="btn btn-success w-100 mb-2 fw-semibold">
                <i class="bi bi-telephone-fill me-2"></i>{{ $property->contact_number }}
            </a>

            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $property->contact_number) }}" 
               target="_blank" class="btn btn-outline-success w-100 fw-semibold">
                <i class="bi bi-whatsapp me-2"></i> WhatsApp
            </a>
        @else
            <a href="{{ $property->url }}" target="_blank" class="btn btn-outline-primary w-100 fw-semibold">
                <i class="bi bi-box-arrow-up-right me-2"></i>View Original Listing
            </a>
        @endif
    </div>
@endif
