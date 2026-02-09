@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-center">Edit Property</h2>
    @include('property.form', ['property' => $property])
</div>
@endsection
