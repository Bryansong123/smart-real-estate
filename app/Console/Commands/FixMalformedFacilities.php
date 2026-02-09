<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixMalformedFacilities extends Command
{
    protected $signature = 'fix:facilities';
    protected $description = 'Fix malformed facilities JSON entries in the properties table';

    public function handle()
    {
        $properties = DB::table('properties')->select('id', 'facilities')->get();

        $fixedCount = 0;
        $skippedCount = 0;

        foreach ($properties as $property) {
            $original = $property->facilities;

            if (is_null($original) || is_array($original)) {
                $skippedCount++;
                continue;
            }

            // Step 1: Try decoding if it's a proper JSON string
            if (is_string($original)) {
                $decoded = @json_decode($original, true);

                // Step 2: If failed, strip extra quotes and decode again
                if (!is_array($decoded)) {
                    $stripped = trim($original, "\"'");
                    $decoded = @json_decode($stripped, true);
                }

                // Step 3: If still not an array, try to explode comma-separated string
                if (!is_array($decoded)) {
                    $fallback = array_map('trim', explode(',', $original));
                    if (count($fallback) > 1) {
                        $decoded = $fallback;
                    }
                }

                // Step 4: If successful, update DB
                if (is_array($decoded)) {
                    DB::table('properties')
                        ->where('id', $property->id)
                        ->update(['facilities' => json_encode($decoded)]);
                    $fixedCount++;
                } else {
                    $this->warn("⚠️ Could not decode or fix facilities for property ID {$property->id}");
                }
            } else {
                $this->warn("❌ Unexpected type for property ID {$property->id}: " . gettype($original));
            }
        }

        $this->info("✅ Fixed $fixedCount malformed facilities entries. Skipped $skippedCount clean/empty entries.");
    }
}
