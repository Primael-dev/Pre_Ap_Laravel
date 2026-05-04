<?php

namespace App\Http\Controllers;

use App\Models\Pointage;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AttendanceController extends Controller
{
    public function point(Request $request)
    {
        return view('attendance.point');
    }

    public function processPoint(Request $request)
    {
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        $today = Carbon::today()->toDateString();

        if (!$latitude || !$longitude) {
            return response()->json(['error' => 'La localisation est obligatoire pour pointer.'], 400);
        }

        $lat = (float) $latitude;
        $lng = (float) $longitude;

        $companyLat = (float) Setting::get('company_lat', 6.370701813598035);
        $companyLng = (float) Setting::get('company_lng', 2.450064815342069);
        $radius = (float) Setting::get('company_radius', 200);

        $distance = $this->haversine($lat, $lng, $companyLat, $companyLng);

        if ($distance > $radius) {
            return response()->json([
                'error' => "Vous êtes trop loin de l'entreprise (" . (int)$distance . "m)."
            ], 400);
        }

        $user = auth()->user();

        $arriveeExiste = Pointage::where('employee_id', $user->id)
            ->where('type', 'arrivee')
            ->where('date', $today)
            ->exists();

        $departExiste = Pointage::where('employee_id', $user->id)
            ->where('type', 'depart')
            ->where('date', $today)
            ->exists();

        if ($arriveeExiste && $departExiste) {
            return response()->json([
                'error' => "Vous avez déjà pointé arrivée et départ aujourd'hui."
            ], 400);
        }

        $typePointage = $arriveeExiste ? 'depart' : 'arrivee';

        Pointage::create([
            'employee_id' => $user->id,
            'type'        => $typePointage,
            'timestamp'   => now(),
            'date'        => $today,
            'latitude'    => $lat,
            'longitude'   => $lng,
        ]);

        $label = $typePointage === 'arrivee' ? 'Arrivée' : 'Départ';

        return response()->json([
            'success' => true,
            'message' => "{$label} enregistrée avec succès !",
            'type'    => $typePointage,
        ]);
    }

    public function location()
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('dashboard.index')->with('error', 'Accès refusé.');
        }

        $settings = [
            'company_lat'    => Setting::get('company_lat', 6.370701813598035),
            'company_lng'    => Setting::get('company_lng', 2.450064815342069),
            'company_radius' => Setting::get('company_radius', 200),
            'company_name'   => Setting::get('company_name', 'Mon Entreprise'),
        ];

        return view('attendance.location', compact('settings'));
    }

    public function updateLocation(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('dashboard.index')->with('error', 'Accès refusé.');
        }

        $request->validate([
            'company_lat'    => 'required|numeric',
            'company_lng'    => 'required|numeric',
            'company_radius' => 'required|integer|min:50|max:1000',
            'company_name'   => 'required|string|max:100',
        ]);

        Setting::set('company_lat', $request->company_lat);
        Setting::set('company_lng', $request->company_lng);
        Setting::set('company_radius', $request->company_radius);
        Setting::set('company_name', $request->company_name);

        return redirect()->route('attendance.location')
            ->with('success', 'Localisation mise à jour avec succès.');
    }

    private function haversine(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $R = 6371000;
        $phi1 = deg2rad($lat1);
        $phi2 = deg2rad($lat2);
        $dphi = deg2rad($lat2 - $lat1);
        $dlambda = deg2rad($lon2 - $lon1);
        $a = sin($dphi / 2) ** 2 + cos($phi1) * cos($phi2) * sin($dlambda / 2) ** 2;
        return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}