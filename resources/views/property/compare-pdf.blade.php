<!DOCTYPE html>
<html>
<head>
    <title>Property Comparison PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            table-layout: fixed;
        }
        th, td {
            border: 1px solid #bbb;
            padding: 6px;
            text-align: center;
            word-wrap: break-word;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .highlight {
            background-color: #d1e7dd;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>Property Comparison Report</h2>

    <p><strong>Lowest Price:</strong> RM{{ number_format($minPrice, 2) }} |
       <strong>Largest Built-Up:</strong> {{ $maxBuiltUp }} sqft |
       <strong>Best Price per Sqft:</strong> RM{{ number_format($minPricePerSqft, 2) }}</p>

    <table>
        <thead>
            <tr>
                <th>Attribute</th>
                @foreach($properties as $property)
                    <th>{{ $property->title }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Price</th>
                @foreach($properties as $p)
                    <td class="{{ $p->price == $minPrice ? 'highlight' : '' }}">
                        RM{{ number_format($p->price, 2) }}
                    </td>
                @endforeach
            </tr>

            <tr><th>Location</th>@foreach($properties as $p)<td>{{ $p->location }}</td>@endforeach</tr>
            <tr><th>Bedrooms</th>@foreach($properties as $p)<td>{{ $p->bedrooms ?? '-' }}</td>@endforeach</tr>
            <tr><th>Bathrooms</th>@foreach($properties as $p)<td>{{ $p->bathrooms ?? '-' }}</td>@endforeach</tr>
            <tr><th>Type</th>@foreach($properties as $p)<td>{{ $p->property_type ?? '-' }}</td>@endforeach</tr>
            <tr><th>Furnishing</th>@foreach($properties as $p)<td>{{ $p->furnishing ?? '-' }}</td>@endforeach</tr>

            <tr>
                <th>Built-up Size</th>
                @foreach($properties as $p)
                    <td class="{{ $p->built_up == $maxBuiltUp ? 'highlight' : '' }}">
                        {{ $p->built_up ?? '-' }} sqft
                    </td>
                @endforeach
            </tr>

            <tr>
                <th>Built-up Price</th>
                @foreach($properties as $p)
                    <td class="{{ $p->built_up_price == $minPricePerSqft ? 'highlight' : '' }}">
                        RM{{ $p->built_up_price ?? '-' }}
                    </td>
                @endforeach
            </tr>

            <tr><th>Land Area</th>@foreach($properties as $p)<td>{{ $p->land_area ?? '-' }} sqft</td>@endforeach</tr>
            <tr><th>Land Area Price</th>@foreach($properties as $p)<td>RM{{ $p->land_area_price ?? '-' }}</td>@endforeach</tr>
            <tr><th>Tenure</th>@foreach($properties as $p)<td>{{ $p->tenure ?? '-' }}</td>@endforeach</tr>
            <tr><th>Listing Type</th>@foreach($properties as $p)<td>{{ $p->listing_type ?? '-' }}</td>@endforeach</tr>
            <tr><th>Unit Type</th>@foreach($properties as $p)<td>{{ $p->unit_type ?? '-' }}</td>@endforeach</tr>
            <tr><th>Title Type</th>@foreach($properties as $p)<td>{{ $p->title_type ?? '-' }}</td>@endforeach</tr>
            <tr><th>Occupancy</th>@foreach($properties as $p)<td>{{ $p->occupancy ?? '-' }}</td>@endforeach</tr>
            <tr><th>Facing Direction</th>@foreach($properties as $p)<td>{{ $p->facing_direction ?? '-' }}</td>@endforeach</tr>
            <tr><th>Agent Name</th>@foreach($properties as $p)<td>{{ $p->agent_name ?? '-' }}</td>@endforeach</tr>
            <tr><th>Contact Number</th>@foreach($properties as $p)<td>{{ $p->contact_number ?? '-' }}</td>@endforeach</tr>

            <tr>
            <th>Facilities</th>
            @foreach($properties as $p)
                @php
                    $facilities = is_array($p->facilities)
                        ? array_filter(array_map('trim', $p->facilities))
                        : array_filter(array_map('trim', explode(',', $p->facilities ?? '')));
                @endphp
                <td>{{ count($facilities) ? implode(', ', $facilities) : '-' }}</td>
            @endforeach
        </tr>


 

        </tbody>
    </table>
</body>
</html>
