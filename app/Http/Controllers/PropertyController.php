<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\PropertyImage;




class PropertyController extends Controller
{
    // Show all properties with pagination and filtering
 public function index(Request $request)
{
    $query = Property::query();

    // 🧠 Keyword Search
    if ($request->filled('keyword')) {
        $keyword = $request->keyword;
        $query->where(function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhere('location', 'like', "%{$keyword}%")
              ->orWhere('agent_name', 'like', "%{$keyword}%");
        });
    }

    // 📍 State Filter
    if ($request->filled('state')) {
        $query->where('location', 'like', '%' . $request->state . '%');
    }

    // 🏙️ City Filter
    if ($request->filled('city')) {
        $query->where('location', 'like', '%' . $request->city . '%');
    }

    // 🏡 Type
    if ($request->filled('property_type')) {
        $query->where('property_type', $request->property_type);
    }

    // 💰 Price Range
    if ($request->filled('min_price')) {
        $query->whereRaw('CAST(price AS DECIMAL(15,2)) >= ?', [filter_var($request->min_price, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION)]);
    }
    if ($request->filled('max_price')) {
        $query->whereRaw('CAST(price AS DECIMAL(15,2)) <= ?', [filter_var($request->max_price, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION)]);
    }

    // 🛏️ Bedrooms / Bathrooms
    if ($request->filled('bedrooms')) {
        $query->where('bedrooms', '>=', intval($request->bedrooms));
    }
    if ($request->filled('bathrooms')) {
        $query->where('bathrooms', '>=', intval($request->bathrooms));
    }

    // 🔃 Sorting
    if ($request->filled('sort')) {
        switch ($request->sort) {
            case 'latest':
                $query->orderByDesc('created_at');
                break;
            case 'low_price':
                $query->orderByRaw('CAST(price AS DECIMAL) ASC');
                break;
            case 'high_price':
                $query->orderByRaw('CAST(price AS DECIMAL) DESC');
                break;
        }
    } else {
        // Default: latest
        $query->orderByDesc('created_at');
    }

    // 🗂️ Paginate with QueryString retained
    $properties = $query->paginate(12)->withQueryString();

    // 📍 Static state list
    $states = [
        'Johor', 'Kedah', 'Kelantan', 'Malacca', 'Negeri Sembilan', 'Pahang',
        'Penang', 'Perak', 'Perlis', 'Sabah', 'Sarawak', 'Selangor',
        'Terengganu', 'Kuala Lumpur', 'Labuan', 'Putrajaya'
    ];

    // 🏷️ Get unique types (sorted)
    $propertyTypes = Property::select('property_type')->distinct()->pluck('property_type')->filter()->unique()->sort()->values()->toArray();

    // ❤️ Wishlist logic
    $wishlistIds = auth()->check()
        ? auth()->user()->wishlist()->pluck('property_id')->toArray()
        : [];

    // 🧾 Return view with filters passed
    return view('property.index', compact(
        'properties', 'states', 'propertyTypes', 'wishlistIds'
    ));
}

public function detail($id)
{
    $property = Property::with(['images'])->findOrFail($id);

    // Get the first image as main
    $property->main_image = optional($property->images->first())->image_path;


    // Similar listings by type
    $similarProperties = Property::where('id', '!=', $id)
        ->where('property_type', $property->property_type)
        ->limit(4)
        ->get();

    // Wishlist logic
    $isWishlisted = false;
    $wishlistIds = [];

    if (auth()->check()) {
        $userWishlist = auth()->user()->wishlist()->pluck('property_id')->toArray();
        $wishlistIds = $userWishlist;
        $isWishlisted = in_array($property->id, $userWishlist);
    }

    // 👉 Price prediction using Flask
   try {
    $response = Http::post('http://127.0.0.1:5000/predict', [
        'location' => $property->location ?? 'Unknown',
        'property_type' => $property->property_type ?? 'Unknown',
        'built_up' => intval(preg_replace('/[^\d]/', '', $property->built_up)),
        'bedrooms' => $property->bedrooms ?? 0,
        'bathrooms' => $property->bathrooms ?? 0,
        'furnishing' => $property->furnishing ?? 'Unknown',
        'tenure' => $property->tenure ?? 'Unknown',
        'unit_type' => $property->unit_type ?? 'Unknown',
        'occupancy' => $property->occupancy ?? 'Unknown',
        'land_area' => intval(preg_replace('/[^\d]/', '', $property->land_area)) ?? 0,
        'facing_direction' => $property->facing_direction ?? 'Unknown',
        'latitude' => $property->latitude ?? 0.0,
        'longitude' => $property->longitude ?? 0.0,
    ]);

    \Log::debug('[Prediction Response]', $response->json());

    $predictedPrice = $response->json()['predicted_price'] ?? null;
} catch (\Exception $e) {
    \Log::error('Prediction failed: ' . $e->getMessage());
    $predictedPrice = null;
}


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
    session()->forget('viewed_property_price');
    session(['viewed_property_price' => $property->price]);


    return view('property.detail', compact(
        'property',
        'similarProperties',
        'isWishlisted',
        'wishlistIds',
        'predictedPrice',
        'priceLabel',
        'priceColor',
        'percentage'
    ));
}


    
    public function show($id)
    {
         return $this->detail($id); // You can redirect it to `detail()`
    }

    // Handle import of scraped data
    public function importScrapedData(Request $request)
    {
        $scrapedProperties = $request->input('properties', []);

        foreach ($scrapedProperties as $scraped) {
            $this->saveScrapedProperty($scraped);
        }

        return response()->json(['message' => 'Properties imported successfully.']);
    }

    public function compare(Request $request)
{
    $propertyIds = $request->input('compare', []);

    if (count($propertyIds) < 2) {
        return redirect()->back()->with('error', 'Please select at least two properties to compare.');
    }

    $properties = Property::whereIn('id', $propertyIds)->get();

    return view('property.compare', compact('properties'));
}

// Show Buy listings (listing_type = 'sale')
public function buy(Request $request)
{
    return $this->filteredListingByType($request, 'sale', 'buy');
}

// Show Rent listings (listing_type = 'rent')
public function rent(Request $request)
{
    return $this->filteredListingByType($request, 'rent', 'rent');
}

// Shared method for filtered listings by type
private function filteredListingByType(Request $request, $listingType, $pageType)
{
    $query = Property::where('listing_type', $listingType);

    // Copy your filtering logic from `index()` here
    if ($request->filled('keyword')) {
        $keyword = $request->keyword;
        $query->where(function($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhere('location', 'like', "%{$keyword}%")
              ->orWhere('agent_name', 'like', "%{$keyword}%");
        });
    }

    if ($request->filled('state')) {
        $query->where('location', 'like', '%' . $request->state . '%');
    }

    if ($request->filled('property_type')) {
        $query->where('property_type', $request->property_type);
    }

    if ($request->filled('min_price')) {
        $query->whereRaw('CAST(price AS DECIMAL(15,2)) >= ?', [floatval($request->min_price)]);
    }

    if ($request->filled('max_price')) {
        $query->whereRaw('CAST(price AS DECIMAL(15,2)) <= ?', [floatval($request->max_price)]);
    }

    if ($request->filled('bedrooms')) {
        $query->where('bedrooms', '>=', intval($request->bedrooms));
    }

    if ($request->filled('bathrooms')) {
        $query->where('bathrooms', '>=', intval($request->bathrooms));
    }

    if ($request->filled('min_built_up')) {
        $query->whereRaw('CAST(built_up AS DECIMAL(10,2)) >= ?', [floatval($request->min_built_up)]);
    }

    if ($request->filled('max_built_up')) {
        $query->whereRaw('CAST(built_up AS DECIMAL(10,2)) <= ?', [floatval($request->max_built_up)]);
    }

    if ($request->filled('sort')) {
        switch ($request->sort) {
            case 'latest':
                $query->orderByDesc('created_at');
                break;
            case 'lowest':
                $query->orderByRaw('CAST(price AS DECIMAL) ASC');
                break;
            case 'highest':
                $query->orderByRaw('CAST(price AS DECIMAL) DESC');
                break;
        }
    }

    $properties = $query->paginate(12)->withQueryString();

    $states = [
        'Johor', 'Kedah', 'Kelantan', 'Malacca', 'Negeri Sembilan', 'Pahang',
        'Penang', 'Perak', 'Perlis', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu', 'Kuala Lumpur', 'Labuan', 'Putrajaya'
    ];

    $propertyTypes = Property::select('property_type')->distinct()->pluck('property_type')->sort()->toArray();

    $wishlistIds = auth()->check()
        ? auth()->user()->wishlist()->pluck('property_id')->toArray()
        : [];

    return view('property.index', compact('properties', 'states', 'propertyTypes', 'wishlistIds', 'pageType'));
}

public function home(Request $request)
{
    $query = Property::query();

    // Apply filters if provided
    if ($request->filled('state')) {
        $query->where('location', 'like', '%' . $request->state . '%');
    }

    if ($request->filled('property_type')) {
        $query->where('property_type', $request->property_type);
    }

    if ($request->filled('min_price')) {
        $query->where('price', '>=', floatval($request->min_price));
    }

    if ($request->filled('max_price')) {
        $query->where('price', '<=', floatval($request->max_price));
    }

    if ($request->filled('bedrooms')) {
        $query->where('bedrooms', '>=', intval($request->bedrooms));
    }

    if ($request->filled('bathrooms')) {
        $query->where('bathrooms', '>=', intval($request->bathrooms));
    }

    if ($request->filled('min_built_up')) {
        $query->whereRaw('CAST(built_up AS DECIMAL) >= ?', [floatval($request->min_built_up)]);
    }

    if ($request->filled('max_built_up')) {
        $query->whereRaw('CAST(built_up AS DECIMAL) <= ?', [floatval($request->max_built_up)]);
    }

    if ($request->filled('listing_type')) {
    $query->where('listing_type', $request->listing_type);
    }


    // Featured listings (e.g., latest 6)
    $properties = $query->latest()->take(6)->get();

    $states = Property::select('location')->distinct()->pluck('location')->sort()->toArray();
    $propertyTypes = Property::select('property_type')->distinct()->pluck('property_type')->sort()->toArray();

    // 🔥 Add this: get wishlisted property IDs for the logged-in user
    $wishlistIds = auth()->check()
        ? auth()->user()->wishlist()->pluck('property_id')->toArray()
        : [];

    // ✅ Return view with all variables
    return view('home', compact('properties', 'states', 'propertyTypes', 'wishlistIds'));
}




    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'bedrooms' => 'required|integer',
            'bathrooms' => 'required|integer',
            'location' => 'required',
            'property_type' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Geocode location
        $address = $request->input('location');
        $geo = $this->geocodeLocation($address);

        $property = new Property();
        $property->user_id = Auth::id();
        $property->title = $request->title;
        $property->description = $request->description;
        $property->price = $request->price;
        $property->bedrooms = $request->bedrooms;
        $property->bathrooms = $request->bathrooms;
        $property->built_up = $request->built_up;
        $property->land_area = $request->land_area;
        $property->property_type = $request->property_type;
        $property->furnishing = $request->furnishing;
        $property->agent_name = $request->agent_name;
        $property->contact_number = $request->contact_number;
        $property->location = $address;
        $property->listing_type = $request->listing_type;
        $property->tenure = $request->tenure;
        $property->title_type = $request->title_type;
        $property->unit_type = $request->unit_type;
        $property->occupancy = $request->occupancy;
        $property->facing_direction = $request->facing_direction;
        $property->latitude = $geo['lat'] ?? null;
        $property->longitude = $geo['lng'] ?? null;
        $property->url = 'user-uploaded'; // placeholder
        $property->save();
        $property->facilities = $request->input('facilities', []);



        if ($request->hasFile('images')) {
            $first = true;
            foreach ($request->file('images') as $index => $image) {
                $filename = 'property_' . $property->id . '_img' . ($index + 1) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images'), $filename);

                $propertyImage = new PropertyImage();
                $propertyImage->property_id = $property->id;
                $propertyImage->image_path = $filename;
                $propertyImage->save();

                if ($first) {
                    $property->image = $filename;
                    $property->save();
                    $first = false;
                }
            }
        }

        return redirect()->route('property.my')->with('success', 'Property listed successfully.');
    }

    private function geocodeLocation($address)
    {
        $apiKey = env('GOOGLE_MAPS_API_KEY');
        $url = 'https://maps.googleapis.com/maps/api/geocode/json?address=' . urlencode($address) . '&key=' . $apiKey;

        try {
            $response = Http::get($url);
            $json = $response->json();
            if ($json['status'] === 'OK') {
                return $json['results'][0]['geometry']['location'];
            }
        } catch (\Exception $e) {
            logger()->error('Geocoding failed: ' . $e->getMessage());
        }

        return ['lat' => null, 'lng' => null];
    }



public function myListings()
{
    $properties = Property::where('user_id', auth()->id())->latest()->paginate(10);
    return view('property.my-listings', compact('properties'));
}
    // Save or update individual property
    private function saveScrapedProperty(array $scraped)
    {
        $bedrooms = intval(preg_replace('/\D/', '', $scraped['bedrooms'] ?? '0'));
        $bathrooms = intval(preg_replace('/\D/', '', $scraped['bathrooms'] ?? '0'));
        $price = $this->cleanPrice($scraped['price'] ?? '');

        $property = Property::updateOrCreate(
    ['url' => $scraped['url']],
    [
        'title' => $scraped['title'] ?? 'N/A',
        'price' => $price,
        'location' => $scraped['location'] ?? 'N/A',
        'property_type' => $scraped['property_type'] ?? 'N/A',
        'bedrooms' => $bedrooms,
        'bathrooms' => $bathrooms,
        'built_up' => $scraped['built_up'] ?? 'N/A',
        'furnishing' => $scraped['furnishing'] ?? 'N/A',
        'agent_name' => $scraped['agent_name'] ?? 'N/A',
        'contact_number' => $scraped['contact_number'] ?? 'N/A',
        'google_map' => $scraped['google_map'] ?? null,
        'listing_id' => $scraped['listing_id'] ?? null,
        'listing_type' => $scraped['listing_type'] ?? null,
        'land_area' => $scraped['land_area'] ?? null,
        'land_area_price' => $scraped['land_area_price'] ?? null,
        'built_up_price' => $scraped['built_up_price'] ?? null,
        'tenure' => $scraped['tenure'] ?? null,
        'title_type' => $scraped['title_type'] ?? null,
        'unit_type' => $scraped['unit_type'] ?? null,
        'occupancy' => $scraped['occupancy'] ?? null,
        'facing_direction' => $scraped['facing_direction'] ?? null,
    ]
);


        // Update images
        if (!empty($scraped['images']) && is_array($scraped['images'])) {
            $property->images()->delete(); // Delete old
            foreach ($scraped['images'] as $img) {
                $property->images()->create([
                    'image_path' => $img,
                ]);
            }
        }
    }

        // For upload
        public function upload() {
            $user = auth()->user();
            $selectedFacilities = []; // No pre-selection when uploading new
            return view('property.upload', [
                'property' => null,
                'selectedFacilities' => $selectedFacilities,
                'user' => $user
            ]);
        }


// For edit
        public function edit(Property $property) {
            abort_unless($property->user_id == auth()->id(), 403);
            return view('property.edit', compact('property'));
        }


        public function destroy(Property $property)
        {
            abort_unless($property->user_id == auth()->id(), 403);
            $property->delete();

            return redirect()->route('property.my')->with('success', 'Property deleted successfully.');

        }

        public function update(Request $request, Property $property)
            {
                abort_unless($property->user_id == auth()->id(), 403);

                $data = $request->validate([
                    'title' => 'required|string',
                    'description' => 'required|string',
                    'price' => 'required|numeric',
                    'bedrooms' => 'required|integer',
                    'bathrooms' => 'required|integer',
                    'property_type' => 'required|string',
                    'built_up' => 'nullable|numeric',
                    'land_area' => 'nullable|numeric',
                    'location' => 'required|string',
                    'facilities' => 'nullable|array',
                    'facilities.*' => 'string',
                ]);

                $property->update($data);

                return redirect()->route('property.my')->with('success', 'Property updated successfully.');
            }



    // Clean & normalize price values
    private function cleanPrice($price)
    {
        $price = strtoupper(trim($price));
        $price = str_replace(['RM', ',', ' '], '', $price);

        if (strpos($price, 'M') !== false) {
            return floatval($price) * 1_000_000;
        } elseif (strpos($price, 'K') !== false) {
            return floatval($price) * 1_000;
        }

        return floatval(preg_replace('/[^\d.]/', '', $price));
    }
}


