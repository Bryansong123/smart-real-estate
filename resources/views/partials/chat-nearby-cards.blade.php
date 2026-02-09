@foreach ($cards as $card)
    <div class="card mb-3 shadow-sm border-0" style="border-radius: 1rem; overflow: hidden;">
        <div class="row g-0">
            <div class="col-md-5">
                <img src="{{ $card['image'] }}" class="w-100 h-100 object-fit-cover" style="min-height: 180px;" alt="{{ $card['title'] }}">
            </div>
            <div class="col-md-7 d-flex align-items-center">
                <div class="card-body">
                    <h5 class="card-title mb-2">{{ $card['title'] }}</h5>
                    <p class="card-text mb-1 text-muted">
                  <i class="bi bi-star-fill text-warning me-1"></i>
                  <strong>Rating:</strong> {{ $card['rating'] ?? 'N/A' }}
              </p>

              @if(isset($card['distance']))
                  <p class="card-text mb-1">
                      <strong>Distance:</strong> {{ number_format($card['distance'], 1) }} km away
                  </p>
              @endif

                    <p class="card-text mb-2"><strong>Address:</strong> {{ $card['text'] }}</p>
                    <a href="{{ $card['url'] }}" class="btn btn-sm btn-primary" target="_blank">View on Maps</a>
                </div>
            </div>
        </div>
    </div>
@endforeach
