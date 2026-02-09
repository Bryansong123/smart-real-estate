<section class="cities">
    <h2 class="text-center">Find Properties in These Cities</h2>
    <div class="city-cards">
        @foreach (['Kuala Lumpur','Puchong','Kajang','Sunway','Putrajaya'] as $city)
            <div class="city-card">
                <img src="/images/{{ strtolower(str_replace(' ', '', $city)) }}.jpg" alt="{{ $city }}">
                <h3>{{ $city }}</h3>
            </div>
        @endforeach
    </div>
</section>
