{{-- Search Filter --}}
    <form method="GET" action="{{ route('properties.index') }}" class="row g-3 mb-4 align-items-end">
    <div class="col-md-4">
        <label for="keyword" class="form-label">Keyword</label>
        <input type="text" name="keyword" id="keyword" class="form-control" placeholder="Enter Keyword" value="{{ request('keyword') }}">
    </div>

    <div class="col-md-2">
        <label for="state" class="form-label">State</label>
        <select name="state" id="state" class="form-select">
            <option value="">All States</option>
            @isset($states)
                @foreach($states as $state)
                    <option value="{{ $state }}" {{ request('state') == $state ? 'selected' : '' }}>{{ $state }}</option>
                @endforeach
            @endisset
        </select>
    </div>

    <div class="col-md-2">
        <label for="type" class="form-label">Type</label>
        <select name="type" id="type" class="form-select">
            <option value="">All Types</option>
            @isset($propertyTypes)
                @foreach($propertyTypes as $type)
                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            @endisset
        </select>
    </div>

    <div class="col-md-2">
        <button type="submit" class="btn btn-warning w-100 mt-4">Search</button>
    </div>
  </form>

<div class="row mt-4">
    <div class="col-lg-9"></div>


