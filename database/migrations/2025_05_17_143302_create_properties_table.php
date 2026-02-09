<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            
            $table->string('title');
            $table->string('price')->nullable();         
            $table->string('location')->nullable();
            $table->string('description')->nullable();
            $table->string('property_type')->nullable();
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->string('built_up')->nullable();
            $table->string('furnishing')->nullable();       
            $table->string('agent_profile')->nullable();
            $table->string('agent_name')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('image')->nullable();
            $table->string('url')->nullable();   
            $table->string('google_map')->nullable();
            $table->string('listing_id')->nullable();
            $table->string('land_area_price')->nullable();
            $table->string('built_up_price')->nullable();
            $table->string('tenure')->nullable();
            $table->string('land_area')->nullable();
            $table->string('title_type')->nullable();
            $table->string('unit_type')->nullable();
            $table->string('occupancy')->nullable();
            $table->string('facing_direction')->nullable();
            $table->decimal('latitude')->nullable();
            $table->decimal('longitude')->nullable();
            $table->enum('listing_type', ['sale', 'rent'])->default('sale');


        
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
