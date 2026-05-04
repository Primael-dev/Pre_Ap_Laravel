<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function pending()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard.index')->with('error', 'Accès refusé.');
        }
        $pending_users = User::where('is_approved', false)->get();
        return view('users.pending', compact('pending_users'));
    }

    public function approve(Request $request, $pk)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard.index')->with('error', 'Accès refusé.');
        }

        $user = User::findOrFail($pk);
        $action = $request->input('action');

        if ($action === 'approve') {
            $user->is_approved = true;
            $user->save();
            return redirect()->route('users.pending')
                ->with('success', "{$user->full_name} a été approuvé.");
        } elseif ($action === 'reject') {
            $user->delete();
            return redirect()->route('users.pending')
                ->with('success', 'Compte supprimé.');
        }

        return redirect()->route('users.pending');
    }

    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard.index')->with('error', 'Accès refusé.');
        }
        $users = User::where('is_approved', true)
            ->orderBy('role')
            ->orderBy('last_name')
            ->get();
        return view('users.index', compact('users'));
    }

    public function promote(Request $request, $pk)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard.index')->with('error', 'Accès refusé.');
        }

        $user = User::findOrFail($pk);
        $new_role = $request->input('role');

        if (in_array($new_role, ['admin', 'manager', 'employee'])) {
            $user->role = $new_role;
            $user->save();
            return redirect()->route('users.index')
                ->with('success', "{$user->full_name} est maintenant {$new_role}.");
        }

        return redirect()->route('users.index');
    }

    public function destroy($pk)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard.index')->with('error', 'Accès refusé.');
        }

        $user = User::findOrFail($pk);

        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $nom = $user->full_name;
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', "{$nom} a été supprimé.");
    }
}