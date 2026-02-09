@if(!is_null($predictedPrice) && is_numeric($predictedPrice))
    <div class="mt-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="fw-semibold mb-3 text-muted">
                    <i class="bi bi-bar-chart-line text-{{ $priceColor }} me-2"></i>
                    AI Price Insight
                </h5>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded bg-light border">
                            <p class="mb-1 text-muted small">Predicted Market Value</p>
                            <h5 class="text-success mb-0">RM {{ number_format($predictedPrice, 2) }}</h5>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded bg-light border">
                            <p class="mb-1 text-muted small">Listing Price</p>
                            <h5 class="text-dark mb-0">RM {{ number_format($property->price, 2) }}</h5>
                        </div>
                    </div>
                </div>

                <div class="alert alert-{{ $priceColor }} d-flex align-items-center justify-content-between">
                    <div>
                        <span class="badge bg-{{ $priceColor }} px-3 py-2">{{ $priceLabel }}</span>
                        <span class="ms-2 small">({{ $percentage > 0 ? '+' : '' }}{{ round($percentage, 2) }}%)</span>
                    </div>
                    <i class="bi bi-graph-up-arrow fs-5 text-{{ $priceColor }}"></i>
                </div>

                <p class="text-muted small mb-0" data-bs-toggle="tooltip" title="Prediction based on similar listings and historical pricing data.">
                    Estimated using AI trained on historical & local listings.
                </p>
            </div>
        </div>
    </div>
@endif
