<?php

namespace App\Modules\Attendance\Services;

class GeofencingService
{
    /**
     * Calculate the distance between two GPS coordinates using the Haversine formula.
     *
     * @param float $lat1
     * @param float $lon1
     * @param float $lat2
     * @param float $lon2
     * @return float Distance in meters
     */
    public function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // Earth radius in meters

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Check if a coordinate is within a branch location's allowed radius.
     */
    public function isWithinRange(float $empLat, float $empLng, float $branchLat, float $branchLng, int $radiusMeters): bool
    {
        $distance = $this->calculateDistance($empLat, $empLng, $branchLat, $branchLng);
        return $distance <= $radiusMeters;
    }
}
