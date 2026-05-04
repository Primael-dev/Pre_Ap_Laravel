<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pointage;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $user = auth()->user();

        $arrivee = Pointage::where('employee_id', $user->id)
            ->where('type', 'arrivee')
            ->where('date', $today)
            ->first();

        $depart = Pointage::where('employee_id', $user->id)
            ->where('type', 'depart')
            ->where('date', $today)
            ->first();

        $stats = null;
        $pending_count = null;

        if (in_array($user->role, ['admin', 'manager'])) {
            $total_employes = User::where('is_approved', true)->count();
            $presents = Pointage::where('type', 'arrivee')
                ->where('date', $today)
                ->distinct('employee_id')
                ->count('employee_id');
            $absents = $total_employes - $presents;

            $stats = [
                'total'    => $total_employes,
                'presents' => $presents,
                'absents'  => $absents,
            ];
        }

        if ($user->role === 'admin') {
            $pending_count = User::where('is_approved', false)->count();
        }

        return response()
            ->view('dashboard.index', compact('arrivee', 'depart', 'stats', 'pending_count', 'today'))
            ->header('Cache-Control', 'no-store, no-cache');
    }
}