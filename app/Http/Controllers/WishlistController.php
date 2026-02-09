<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class WishlistController extends Controller
{
    // Toggle wishlist (AJAX)
public function toggle(Property $property)
{
    $user = auth()->user();
    if (!$user) {
        return response()->json(['status' => 'unauthenticated'], 403);
    }

    $existing = $user->wishlist()->where('property_id', $property->id)->first();

    if ($existing) {
        $existing->delete();
        return response()->json(['status' => 'removed']);
    } else {
        $user->wishlist()->create(['property_id' => $property->id]);
        return response()->json(['status' => 'added']);
    }
}




    // Show wishlist page
    public function index()
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to view your wishlist.');
        }

        // Load properties with images
        $wishlistedProperties = $user->wishlist()->with('property')->get()->pluck('property');

        return view('property.wishlist', compact('wishlistedProperties'));

    }
}
