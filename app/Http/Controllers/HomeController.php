<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::query();

        // Filters
        if ($request->filled('state')) {
            $query->where('location', 'like', '%' . $request->state . '%');
        }

        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }

        if ($request->filled('bathrooms')) {
            $query->where('bathrooms', '>=', $request->bathrooms);
        }

        if ($request->filled('min_built_up')) {
            $query->where('built_up', '>=', $request->min_built_up);
        }

        if ($request->filled('max_built_up')) {
            $query->where('built_up', '<=', $request->max_built_up);
        }

        // Get 6 random filtered properties or fallback to random 6 if no filters
        $properties = $query->inRandomOrder()->limit(6)->get();

        // For search dropdowns
        $states = Property::select('location')->distinct()->pluck('location');
        $propertyTypes = Property::select('property_type')->distinct()->pluck('property_type');

        return view('home', compact('properties', 'states', 'propertyTypes'));
    }
}

