@extends('layouts.app')

@section('title', 'Dashboard — Présence App')

@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="page-header" style="margin-bottom:1.2rem;">
    <h1 style="font-size:1.3rem;font-weight:700;letter-spacing:-0.02em;">Bonjour, {{ auth()->user()->first_name }} !</h1>
    <p style="color:var(--muted);font-size:0.85rem;margin-top:0.15rem;">{{ \Carbon\Carbon::parse($today)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</p>
</div>

@if($stats)
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.2rem;">
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);padding:1rem 1.2rem;display:flex;align-items:center;gap:0.9rem;box-shadow:var(--shadow);">
        <div style="width:40px;height:40px;border-radius:var(--radius-sm);background:var(--primary-light);color:var(--primary-dark);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div>
            <div style="font-size:1.6rem;font-weight:700;line-height:1;letter-spacing:-0.03em;">{{ $stats['total'] }}</div>
            <div style="font-size:0.78rem;color:var(--muted);margin-top:0.2rem;">Employés</div>
        </div>
    </div>
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);padding:1rem 1.2rem;display:flex;align-items:center;gap:0.9rem;box-shadow:var(--shadow);">
        <div style="width:40px;height:40px;border-radius:var(--radius-sm);background:var(--success-light);color:#2E9E56;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 6L9 17l-5-5"/></svg>
        </div>
        <div>
            <div style="font-size:1.6rem;font-weight:700;line-height:1;letter-spacing:-0.03em;">{{ $stats['presents'] }}</div>
            <div style="font-size:0.78rem;color:var(--muted);margin-top:0.2rem;">Présents</div>
        </div>
    </div>
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);padding:1rem 1.2rem;display:flex;align-items:center;gap:0.9rem;box-shadow:var(--shadow);">
        <div style="width:40px;height:40px;border-radius:var(--radius-sm);background:var(--danger-light);color:var(--danger);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6M9 9l6 6"/></svg>
        </div>
        <div>
            <div style="font-size:1.6rem;font-weight:700;line-height:1;letter-spacing:-0.03em;">{{ $stats['absents'] }}</div>
            <div style="font-size:0.78rem;color:var(--muted);margin-top:0.2rem;">Absents</div>
        </div>
    </div>
</div>
@endif

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">

    {{-- POINTAGE --}}
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);box-shadow:var(--shadow);overflow:hidden;">
        <div style="padding:0.85rem 1.2rem;border-bottom:1px solid var(--border);font-weight:600;font-size:0.875rem;background:#F7F8F9;display:flex;align-items:center;justify-content:space-between;">
            Pointage du jour
            @if($arrivee)<span style="font-size:0.7rem;font-weight:600;background:var(--success-light);color:#2E9E56;padding:0.2rem 0.6rem;border-radius:20px;border:1px solid #B7E8C8;">● Présent</span>@endif
        </div>
        <div style="padding:1.2rem;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                <div style="border:1px solid {{ $arrivee ? 'var(--primary)' : 'var(--border)' }};border-radius:var(--radius-md);padding:1rem;text-align:center;background:{{ $arrivee ? 'var(--primary-light)' : 'white' }};">
                    <div style="width:36px;height:36px;border-radius:50%;background:{{ $arrivee ? 'var(--primary)' : 'var(--bg)' }};display:flex;align-items:center;justify-content:center;margin:0 auto 0.5rem;color:{{ $arrivee ? 'white' : 'var(--muted)' }};">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div style="font-size:0.72rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.3rem;">Arrivée</div>
                    @if($arrivee)
                        <div style="font-size:1.3rem;font-weight:700;letter-spacing:-0.02em;">{{ \Carbon\Carbon::parse($arrivee->timestamp)->format('H:i') }}</div>
                    @else
                        <div style="font-size:0.85rem;color:#C8CDD1;">--:--</div>
                    @endif
                </div>
                <div style="border:1px solid {{ $depart ? 'var(--primary)' : 'var(--border)' }};border-radius:var(--radius-md);padding:1rem;text-align:center;background:{{ $depart ? 'var(--primary-light)' : 'white' }};">
                    <div style="width:36px;height:36px;border-radius:50%;background:{{ $depart ? 'var(--primary)' : 'var(--bg)' }};display:flex;align-items:center;justify-content:center;margin:0 auto 0.5rem;color:{{ $depart ? 'white' : 'var(--muted)' }};">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    </div>
                    <div style="font-size:0.72rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.3rem;">Départ</div>
                    @if($depart)
                        <div style="font-size:1.3rem;font-weight:700;letter-spacing:-0.02em;">{{ \Carbon\Carbon::parse($depart->timestamp)->format('H:i') }}</div>
                    @else
                        <div style="font-size:0.85rem;color:#C8CDD1;">--:--</div>
                    @endif
                </div>
            </div>

            @if(!$arrivee || !$depart)
            <a href="{{ route('attendance.point') }}" style="display:flex;align-items:center;justify-content:center;gap:0.5rem;width:100%;padding:0.8rem;margin-top:1rem;border-radius:var(--radius-sm);border:none;background:var(--primary);color:var(--text);font-family:'DM Sans',sans-serif;font-weight:600;font-size:0.9rem;text-decoration:none;transition:background 0.15s;box-shadow:0 2px 8px rgba(9,200,234,0.3);">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                {{ !$arrivee ? 'Pointer mon arrivée' : 'Pointer mon départ' }}
            </a>
            @else
            <div style="text-align:center;padding:0.8rem 0 0;font-size:0.82rem;color:var(--muted);">Journée complète enregistrée ✓</div>
            @endif
        </div>
    </div>

    {{-- INFO COMPTE --}}
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);box-shadow:var(--shadow);overflow:hidden;">
        <div style="padding:0.85rem 1.2rem;border-bottom:1px solid var(--border);font-weight:600;font-size:0.875rem;background:#F7F8F9;">
            Mon profil
        </div>
        <div style="padding:1.5rem;display:flex;flex-direction:column;gap:0.85rem;">
            <div style="display:flex;align-items:center;gap:1rem;">
                <div style="width:52px;height:52px;border-radius:50%;background:var(--primary-light);color:var(--primary-dark);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.1rem;flex-shrink:0;">
                    {{ auth()->user()->first_name[0] }}{{ auth()->user()->last_name[0] }}
                </div>
                <div>
                    <div style="font-weight:700;font-size:1rem;">{{ auth()->user()->full_name }}</div>
                    <div style="font-size:0.8rem;color:var(--muted);">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;margin-top:0.25rem;">
                <div style="background:var(--bg);border-radius:var(--radius-sm);padding:0.75rem;">
                    <div style="font-size:0.7rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.25rem;">Rôle</div>
                    <div style="font-size:0.875rem;font-weight:600;">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
                <div style="background:var(--bg);border-radius:var(--radius-sm);padding:0.75rem;">
                    <div style="font-size:0.7rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.25rem;">Département</div>
                    <div style="font-size:0.875rem;font-weight:600;">{{ auth()->user()->department ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
    .alert { padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.85rem; font-weight: 500; border: 1px solid; }
    .alert-success { background: var(--success-light); color: #2E9E56; border-color: #B7E8C8; }
    .alert-error { background: var(--danger-light); color: var(--danger); border-color: #F5C6C6; }
    @media (max-width: 768px) {
        div[style*="grid-template-columns:repeat(3"] { grid-template-columns: 1fr 1fr !important; }
        div[style*="grid-template-columns:1fr 1fr"] { grid-template-columns: 1fr !important; }
    }
</style>
@endsection