<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Property;

class PricePredictionController extends Controller{
  public function show(Property $property){
    try {
        // Parse facilities JSON string to PHP array
        $facilities = json_decode($property->facilities ?? '[]', true);
        if (!is_array($facilities)) {
            $facilities = [];
        }

        $response = Http::post('http://127.0.0.1:5000/predict', [
            'location' => $property->location,
            'property_type' => $property->property_type,
            'built_up' => intval(preg_replace('/[^\d]/', '', $property->built_up)),
            'bedrooms' => $property->bedrooms,
            'bathrooms' => $property->bathrooms,
            'furnishing' => $property->furnishing ?: 'Unfurnished',
            'tenure' => $property->tenure ?: 'Freehold',
            'unit_type' => $property->unit_type ?: 'Condominium',
            'occupancy' => $property->occupancy ?: 'Vacant',
            'land_area' => intval(preg_replace('/[^\d]/', '', $property->land_area)),
            'facing_direction' => $property->facing_direction ?: 'Unknown',
            'latitude' => $property->latitude,
            'longitude' => $property->longitude,
            'completion_year' => $property->completion_year,
            'developer' => $property->developer ?: 'Unknown',
            'title_type' => $property->title_type ?: 'Unknown',
            'sale_status' => $property->sale_status ?: 'Unknown',

            // ✅ Pass facilities as array
            'facilities' => $facilities,
        ]);

        $predictedPrice = $response->json()['predicted_price'] ?? null;

        // Pricing logic
        $priceLabel = null;
        $priceColor = null;
        $percentage = null;

        if (isset($predictedPrice)) {
            $diff = $property->price - $predictedPrice;
            $percentage = ($diff / $predictedPrice) * 100;

            if ($percentage > 10) {
                $priceLabel = "Overpriced";
                $priceColor = "danger";
            } elseif ($percentage < -10) {
                $priceLabel = "Underpriced";
                $priceColor = "success";
            } else {
                $priceLabel = "Fairly Priced";
                $priceColor = "warning";
            }
        }

        return view('property.detail', compact(
            'property',
            'predictedPrice',
            'priceLabel',
            'priceColor',
            'percentage',
            'isWishlisted',
            'similarProperties',
            'wishlistIds'
        ));
    } catch (\Exception $e) {
        return back()->with('error', 'Prediction failed: ' . $e->getMessage());
    }
}
}