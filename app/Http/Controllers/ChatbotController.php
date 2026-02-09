<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Property;
use App\Models\ChatQuery;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;


class ChatbotController extends Controller
{
    public function respond(Request $request)
    {
          $message = $request->input('message'); // ✅ Get the user message FIRST
            $messageLower = strtolower($message);  // ✅ Now this works

        

        $propertyId = $request->input('property_id'); // get ID from request
        $property = Property::find($propertyId);      // fetch the property from DB
        $formattedPrice = number_format($property->price, 2); // formats like "560,000.00"


        if (!$property) {
            return response()->json(['reply' => 'Sorry, property not found.']);
        }

        $message = $request->input('message');

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => <<<EOT
You are an AI assistant for a Malaysian real estate platform.

The user is asking about this property:

- Title: {$property->title}
- Location: {$property->location}
- Price: RM {$formattedPrice}
- Property ID: {$property->id}

You must answer based only on the provided information. Do not guess or make up property details. If information is missing, tell the user to refer to the property detail page.
1. For property search:
{"type": "filter", "filters": {"location": "...", "price": ..., "property_type": "...", "bedrooms": ...}}

2. For general questions (e.g. loans, stamp duty, market trends, legal fees, investment advice):
{"type": "general", "answer": "..."}

3. For mortgage calculation:
{"type": "mortgage", "price": ..., "downpayment": ..., "interest": ..., "years": ...}

4. For appointment booking:
{"type": "appointment", "name": "...", "contact": "...", "property_id": {$request->input('property_id')}}

5. For document checklist:
{"type": "document_checklist", "purpose": "buy", "nationality": "malaysian"}

6. For loan estimation:
{"type": "loan_estimation", "monthly_income": 5000, "loan_amount": 500000}

7. For nearby amenities around a property:
{"type": "nearby", "location": "...", "category": "..."}

If the user asks about nearby amenities like hospitals, schools, supermarkets, clinics, malls, restaurants, etc. return:
{"type": "nearby", "location": "{$property->location}", "category": "hospital"} 
(Replace "hospital" with the actual category the user asked)


Do not explain the format. Only respond with valid JSON.
EOT
                ],
                ['role' => 'user', 'content' => $message],
            ],
        ]);

        $raw = $response->json();
        if (!isset($raw['choices'][0]['message']['content'])) {
            Log::error('OpenAI missing content', ['response' => $raw]);
            return response()->json(['reply' => 'Sorry, I could not process your request.']);
        }
$rawContent = $raw['choices'][0]['message']['content'] ?? '{}';
preg_match('/\{.*\}/s', $rawContent, $matches);
$jsonString = $matches[0] ?? '{}';
$content = json_decode($jsonString, true);

// Fallback: Try to detect loan estimation manually
if (!is_array($content) || !isset($content['type'])) {
    $lowerMsg = strtolower($message);
    if (str_contains($lowerMsg, 'afford') || str_contains($lowerMsg, 'loan') || str_contains($lowerMsg, 'buy') || str_contains($lowerMsg, 'salary') || str_contains($lowerMsg, 'income')) {
        // Attempt to extract income
        preg_match('/rm\s?(\d{3,6})/i', $message, $incomeMatch);
        $income = isset($incomeMatch[1]) ? floatval($incomeMatch[1]) : 0;

        $content = [
            'type' => 'loan_estimation',
            'monthly_income' => $income,
            'loan_amount' => 0 // will be filled from property later
        ];
    } else {
        Log::warning('Invalid GPT JSON and fallback failed', ['raw' => $rawContent, 'json' => $jsonString]);
        return response()->json(['reply' => 'Sorry, I couldn’t understand your request.']);
    }
}


        ChatQuery::create([
            'message' => $message,
            'filters' => in_array($content['type'], ['filter', 'compare']) ? json_encode($content) : null,
            'response' => $content['type'] === 'general' ? $content['answer'] : null,
        ]);

        // General Answer
        if ($content['type'] === 'general') {
            return response()->json([
                'reply' => nl2br($content['answer']),
                'cards' => null,
            ]);
        }

        // Property Search
        if ($content['type'] === 'filter') {
            $filters = $content['filters'] ?? [];
            $query = Property::query();

            $filterMap = [
                'location' => 'like',
                'property_type' => 'like',
                'furnishing' => 'like',
                'tenure' => 'like',
                'title_type' => 'like',
                'unit_type' => 'like',
                'occupancy' => 'like',
                'facing_direction' => 'like',
                'listing_type' => 'like',
                'land_area' => 'like',
                'built_up' => 'like',
                'bedrooms' => '>=',
                'bathrooms' => '>=',
                'price' => '<=',
            ];

            foreach ($filterMap as $field => $operator) {
                if (!empty($filters[$field])) {
                    $value = $filters[$field];

                    if ($field === 'price' && is_string($value) && str_contains(strtolower($value), 'million')) {
                        preg_match('/\d+(\.\d+)?/', $value, $match);
                        $value = ((float) ($match[0] ?? 0)) * 1_000_000;
                    }

                    $operator === 'like'
                        ? $query->where($field, 'like', "%$value%")
                        : $query->where($field, $operator, $value);
                }
            }

            $properties = $query->take(5)->get();

            if ($properties->isEmpty()) {
                $fallback = Property::latest()->take(3)->get();
                $fallbackHtml = view('partials.chat-property-cards', ['properties' => $fallback])->render();
                return response()->json([
                    'reply' => 'No exact match found. Here are some alternatives:',
                    'cards' => $fallbackHtml,
                ]);
            }

            $cardsHtml = view('partials.chat-property-cards', ['properties' => $properties])->render();

            return response()->json([
                'reply' => 'Here are some properties that match:',
                'cardsHtml' => $cardsHtml,
            ]);
        }

if ($content['type'] === 'mortgage') {
    $price = $content['price'] ?? null;

    if (!$price) {
        $propertyId = $request->input('property_id');
        if ($propertyId) {
            $property = Property::find($propertyId);
            if ($property) {
                $price = floatval($property->price);
            }
        }
    }

    if (!$price || $price <= 0) {
        return response()->json([
            'reply' => "Please specify a valid property price or select a property first.",
            'cards' => null,
        ]);
    }

    $down = $content['downpayment'] ?? ($price * 0.2); // 20% default downpayment
    $interest = $content['interest'] ?? 4; // Default interest rate
    $years = $content['years'] ?? 30;     // Default tenure

    $loan = $price - $down;
    $monthlyInterest = $interest / 100 / 12;
    $months = $years * 12;

    $monthlyPayment = ($loan * $monthlyInterest) / (1 - pow(1 + $monthlyInterest, -$months));
    $formatted = number_format($monthlyPayment, 2);
    $loanFormatted = number_format($loan, 2);
    $priceFormatted = number_format($price, 2);
    $downFormatted = number_format($down, 2);

    $reply = <<<EOT
💰 <strong>Estimated Monthly Payment:</strong> RM {$formatted}  
🏦 <strong>Loan Amount:</strong> RM {$loanFormatted}  
📈 <strong>Interest Rate:</strong> {$interest}%  
📅 <strong>Tenure:</strong> {$years} years  
💵 <strong>Downpayment:</strong> RM {$downFormatted}  
🏠 <strong>Property Price:</strong> RM {$priceFormatted}

Use our mortgage calculator on the property page to simulate different values.
EOT;

    return response()->json([
        'reply' => nl2br($reply),
        'cards' => null,
    ]);
}


        // Appointment Booking (with agent info)
if ($content['type'] === 'appointment') {
    $property = Property::find($content['property_id'] ?? null);
    $user = Auth::user();
    $userName = $user?->name ?? 'a potential buyer';

    if ($property && $property->agent_name && $property->contact_number) {
        // Clean and format the agent's phone number
        $agentPhone = preg_replace('/[^0-9]/', '', $property->contact_number);
        if (!str_starts_with($agentPhone, '60')) {
            $agentPhone = '60' . ltrim($agentPhone, '0');
        }

        // Build WhatsApp message
        $message = rawurlencode(
            "Hi {$property->agent_name},\n\nI’m {$userName} and I’m interested in viewing the property \"{$property->title}\". Please let me know your availability.\n\nYou can reply to me here on WhatsApp."
        );

        $whatsappUrl = "https://wa.me/{$agentPhone}?text={$message}";

        return response()->json([
            'reply' => "Thanks <strong>{$userName}</strong>! You can now contact <strong>{$property->agent_name}</strong> via WhatsApp to schedule a viewing: <br><a href=\"{$whatsappUrl}\" target=\"_blank\" class=\"btn btn-sm btn-success mt-2\">Message on WhatsApp</a>",
            'cards' => null,
        ]);
    }

    return response()->json([
        'reply' => "Sorry, we couldn’t find contact details for this property's agent.",
        'cards' => null,
    ]);
}


if ($content['type'] === 'document_checklist') {
    $purpose = strtolower($content['purpose'] ?? 'buy'); // 'buy' or 'rent'
    $nationality = strtolower($content['nationality'] ?? 'malaysian'); // optional

    $checklist = [];

    if ($purpose === 'buy') {
        $checklist = [
            "NRIC copy (or passport for foreigners)",
            "Latest 3-month payslips",
            "EPF statement or income tax return",
            "3–6 months bank statements",
            "Letter of employment or income proof",
            "Booking form & receipt",
            "Sales and Purchase Agreement (SPA)",
        ];

        if ($nationality !== 'malaysian') {
            $checklist[] = "Letter of approval from the Foreign Investment Committee (if applicable)";
            $checklist[] = "Proof of funds transfer (international buyers)";
        }
    } elseif ($purpose === 'rent') {
        $checklist = [
            "NRIC copy or passport",
            "Latest payslips or income proof",
            "Tenancy application form",
            "Security deposit payment receipt",
            "Rental agreement (signed)",
        ];
    }

    $formatted = "<ul>" . implode('', array_map(fn($item) => "<li>$item</li>", $checklist)) . "</ul>";

    return response()->json([
        'reply' => "Here’s a checklist for <strong>{$purpose}</strong>ing a property:<br>{$formatted}",
        'cards' => null,
    ]);
}


if ($content['type'] === 'loan_estimation') {
    $income = floatval($content['monthly_income'] ?? 0);
    $loanAmount = floatval($content['loan_amount'] ?? 0);
    $propertyId = $request->input('property_id');

    // If loan amount not provided, use property price
    if ($loanAmount <= 0 && $propertyId) {
        $property = Property::find($propertyId);
        if ($property) {
            $loanAmount = floatval($property->price ?? 0);
        }
    }

    // Validation
    if ($income <= 0 || $loanAmount <= 0) {
        return response()->json([
            'reply' => "Please provide your monthly income and ensure a valid property is selected for estimation.",
            'cards' => null,
        ]);
    }

    $interestRate = 4.0; // Assume fixed
    $years = 30;

    // Monthly loan repayment calculation
    $monthlyInterest = $interestRate / 100 / 12;
    $numPayments = $years * 12;
    $monthlyRepayment = ($loanAmount * $monthlyInterest) / (1 - pow(1 + $monthlyInterest, -$numPayments));

    $debtRatio = $monthlyRepayment / $income;
    $debtRatioPercentage = $debtRatio * 100;

    $monthlyRepaymentFormatted = number_format($monthlyRepayment, 2);
    $debtRatioFormatted = number_format($debtRatioPercentage, 1);

    if ($debtRatio < 0.4) {
        $advice = "✅ You're likely eligible!<br>Your monthly repayment would be <strong>RM{$monthlyRepaymentFormatted}</strong>, which is <strong>{$debtRatioFormatted}%</strong> of your income.";
    } else {
        $advice = "⚠️ Caution!<br>Your monthly repayment would be <strong>RM{$monthlyRepaymentFormatted}</strong>, which is <strong>{$debtRatioFormatted}%</strong> of your income.<br><br>This may exceed the healthy affordability range. Consider a lower-priced property or a joint loan.";
    }

    return response()->json([
        'reply' => "<strong>💳 Loan Estimation Result</strong><br><br>{$advice}",
        'cards' => null,
    ]);
}




if ($content['type'] === 'nearby') {
    $location = $content['location'] ?? '';
    $rawCategory = strtolower($content['category'] ?? 'hospital');

    // ✅ Map user-friendly categories to valid Google Places types
   $categoryMap = [
    'cinema' => 'movie_theater',
    'movie' => 'movie_theater',
    'mall' => 'shopping_mall',
    'restaurant' => 'restaurant',
    'school' => 'school',
    'hospital' => 'hospital',
    'bank' => 'bank',
    'clinic' => 'doctor',
    'supermarket' => 'supermarket',
    'pharmacy' => 'pharmacy',
    'park' => 'park',
    'university' => 'university',
    'cafe' => 'cafe',
    'petrol station' => 'gas_station',
    'gas station' => 'gas_station',
    'police station' => 'police',
    'playground' => 'park',
    'airport' => 'airport',
    'bus station' => 'bus_station',
    'train station' => 'train_station',
    'mrt' => 'transit_station',
    'lrt' => 'transit_station',
    'ktm' => 'transit_station',
    'monorail' => 'transit_station',
    'transit' => 'transit_station',
];


    $category = $categoryMap[$rawCategory] ?? 'hospital';

    // 🌍 Geocode the location to get lat/lng
    $geoResponse = Http::get('https://maps.googleapis.com/maps/api/geocode/json', [
        'address' => $location,
        'key' => env('GOOGLE_MAPS_API_KEY'),
    ]);

    $geoData = $geoResponse->json();

    if (!isset($geoData['results'][0]['geometry']['location'])) {
        return response()->json(['reply' => 'Unable to find location coordinates.']);
    }

    $lat = $geoData['results'][0]['geometry']['location']['lat'];
    $lng = $geoData['results'][0]['geometry']['location']['lng'];

    // 📍 Get nearby places using corrected category
    $placesResponse = Http::get('https://maps.googleapis.com/maps/api/place/nearbysearch/json', [
        'location' => "$lat,$lng",
        'radius' => 2000,
        'type' => $category,
        'key' => env('GOOGLE_MAPS_API_KEY'),
    ]);

    $places = $placesResponse->json()['results'] ?? [];

    if (empty($places)) {
        return response()->json(['reply' => "No nearby {$rawCategory}s found around {$location}."]);
    }

    $cards = [];

    foreach (array_slice($places, 0, 5) as $place) {
        // 🚫 Skip invalid or incomplete results
        if (empty($place['name']) || empty($place['vicinity'])) {
            continue;
        }

        $placeLat = $place['geometry']['location']['lat'];
        $placeLng = $place['geometry']['location']['lng'];

        // 📏 Calculate distance using Haversine formula
        $earthRadius = 6371;
        $dLat = deg2rad($placeLat - $lat);
        $dLng = deg2rad($placeLng - $lng);
        $a = sin($dLat/2) ** 2 +
             cos(deg2rad($lat)) * cos(deg2rad($placeLat)) *
             sin($dLng/2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;

        $photoRef = $place['photos'][0]['photo_reference'] ?? null;
        $image = $photoRef
            ? "https://maps.googleapis.com/maps/api/place/photo?maxwidth=400&photoreference={$photoRef}&key=" . env('GOOGLE_MAPS_API_KEY')
            : asset('images/default-amenity.jpg');

        $cards[] = [
            'title' => $place['name'],
            'image' => $image,
            'text' => $place['vicinity'],
            'rating' => $place['rating'] ?? 'N/A',
            'url' => "https://www.google.com/maps/place/?q=place_id:{$place['place_id']}",
            'distance' => round($distance, 1),
        ];
    }

    $cardsHtml = view('partials.chat-nearby-cards', ['cards' => $cards])->render();

    return response()->json([
        'reply' => "Here are some nearby <strong>{$rawCategory}s</strong> around <strong>{$location}</strong>:",
        'cardsHtml' => $cardsHtml,
    ]);
}


        return response()->json(['reply' => 'Unexpected type received.']);
    }
}
