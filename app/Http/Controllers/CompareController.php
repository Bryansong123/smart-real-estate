<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use Barryvdh\DomPDF\Facade\Pdf;

class CompareController extends Controller
{
    public function index(Request $request)
    {
        $propertyIds = $request->input('ids');

        if (!is_array($propertyIds) || count($propertyIds) < 2) {
            return redirect()->route('wishlist.index')->with('warning', 'Please select at least two properties to compare.');
        }

        $properties = Property::whereIn('id', $propertyIds)->get()->map(function ($property) {
            $property->price = (float) preg_replace('/[^\d.]/', '', $property->price);
            $property->built_up = (float) preg_replace('/[^\d.]/', '', $property->built_up);
            $property->built_up_price = (float) preg_replace('/[^\d.]/', '', $property->built_up_price);
            $property->land_area = (float) preg_replace('/[^\d.]/', '', $property->land_area);
            $property->land_area_price = (float) preg_replace('/[^\d.]/', '', $property->land_area_price);
            return $property;
        });

        $minPrice = $properties->min('price');
        $maxBuiltUp = $properties->max('built_up');
        $minPricePerSqft = $properties->min('built_up_price');

        return view('property.compare', compact('properties', 'minPrice', 'maxBuiltUp', 'minPricePerSqft'));
    }

        public function exportPdf(Request $request)
        {
            $compareInput = $request->input('compare');

            $ids = [];
            if (is_array($compareInput)) {
                $ids = $compareInput;
            } elseif (is_string($compareInput)) {
                $ids = explode(',', $compareInput);
            } else {
                // unexpected format
                return redirect()->route('wishlist.index')->with('error', 'Invalid property comparison input.');
            }


            $properties = Property::whereIn('id', $ids)->get()->map(function ($property) {
                $property->price = (float) preg_replace('/[^\d.]/', '', $property->price);
                $property->built_up = (float) preg_replace('/[^\d.]/', '', $property->built_up);
                $property->built_up_price = (float) preg_replace('/[^\d.]/', '', $property->built_up_price);
                $property->land_area = (float) preg_replace('/[^\d.]/', '', $property->land_area);
                $property->land_area_price = (float) preg_replace('/[^\d.]/', '', $property->land_area_price);
                return $property;
            });

            $minPrice = $properties->min('price');
            $maxBuiltUp = $properties->max('built_up');
            $minPricePerSqft = $properties->min('built_up_price');

            $pdf = Pdf::loadView('property.compare-pdf', compact('properties', 'minPrice', 'maxBuiltUp', 'minPricePerSqft'));
            return $pdf->download('comparison-report.pdf');
        }

}
