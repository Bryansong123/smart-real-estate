<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;
    protected $table = 'properties';
    protected $fillable = [
        'user_id',
        'title',
        'price',
        'location',
        'description',
        'property_type',
        'bedrooms',
        'bathrooms',
        'built_up',
        'land_area',
        'land_area_price',
        'built_up_price',
        'furnishing',
        'agent_profile',
        'agent_name',
        'contact_number',
        'image',
        'url',
        'google_map',
        'listing_id',
        'listing_type',
        'tenure',
        'title_type',
        'unit_type',
        'occupancy',
        'facing_direction',
        'latitude',
        'longitude',
        'developer',
        'completion_year',
        'total_units',
        'sale_status',
        'facilities',

    ];

    protected $casts = [
        'facilities' => 'array', // 👈 This automatically converts JSON string to array
    ];

    public $timestamps = true;

    // app/Models/Property.php

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function wishlistedBy() {
        return $this->hasMany(Wishlist::class);
    }
    public function user()
        {
            return $this->belongsTo(User::class);
        }



}

