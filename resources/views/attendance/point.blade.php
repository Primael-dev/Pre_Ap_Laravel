@extends('layouts.app')

@section('title', 'Pointage — Présence App')

@section('styles')
<style>
    .point-wrapper {
        min-height: calc(100vh - 56px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
    }
    .point-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        padding: 2.5rem 2rem;
        text-align: center;
        width: 100%;
        max-width: 400px;
    }
    .point-avatar {
        width: 64px; height: 64px;
        border-radius: 50%;
        background: var(--primary-light);
        color: var(--primary-dark);
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 1.3rem;
        margin: 0 auto 0.75rem;
    }
    .point-name { font-size: 1.1rem; font-weight: 700; color: var(--text); }
    .point-role { font-size: 0.82rem; color: var(--muted); margin-top: 0.2rem; margin-bottom: 2rem; }

    .status-box {
        padding: 0.85rem 1rem;
        border-radius: var(--radius-sm);
        margin-bottom: 1.5rem;
        font-size: 0.85rem;
        font-weight: 500;
        border: 1px solid;
        display: flex; align-items: center; gap: 0.5rem; justify-content: center;
    }
    .status-searching { background: #FFFBEB; color: #D97706; border-color: #FDE68A; }
    .status-found { background: var(--success-light); color: #2E9E56; border-color: #B7E8C8; }
    .status-error { background: var(--danger-light); color: var(--danger); border-color: #F5C6C6; }

    .btn-point {
        width: 100%; padding: 0.85rem;
        border-radius: var(--radius-sm);
        border: none;
        background: var(--primary);
        color: var(--text);
        font-family: 'DM Sans', sans-serif;
        font-weight: 600; font-size: 0.95rem;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        transition: background 0.15s;
        box-shadow: 0 2px 8px rgba(9,200,234,0.3);
    }
    .btn-point:hover { background: var(--primary-dark); color: white; }
    .btn-point:disabled { opacity: 0.4; cursor: not-allowed; }

    .result-box {
        padding: 0.85rem 1rem;
        border-radius: var(--radius-sm);
        margin-top: 1rem;
        font-size: 0.875rem;
        font-weight: 600;
        display: none;
        border: 1px solid;
    }
    .result-success { background: var(--success-light); color: #2E9E56; border-color: #B7E8C8; }
    .result-error { background: var(--danger-light); color: var(--danger); border-color: #F5C6C6; }

    .back-link {
        display: inline-flex; align-items: center; gap: 0.4rem;
        margin-top: 1.5rem;
        color: var(--muted); text-decoration: none;
        font-size: 0.85rem; font-weight: 500;
        transition: color 0.15s;
    }
    .back-link:hover { color: var(--text); }

    .spinner {
        width: 16px; height: 16px;
        border: 2px solid rgba(0,0,0,0.15);
        border-top-color: var(--text);
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
        display: none;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>
@endsection

@section('content')
<div class="point-wrapper">
    <div class="point-card">

        <div class="point-avatar">
            {{ auth()->user()->first_name[0] }}{{ auth()->user()->last_name[0] }}
        </div>
        <div class="point-name">{{ auth()->user()->full_name }}</div>
        <div class="point-role">{{ ucfirst(auth()->user()->role) }} — {{ auth()->user()->department ?? 'Aucun département' }}</div>

        <div class="status-box status-searching" id="status-box">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span id="status-text">Récupération de votre position...</span>
        </div>

        <button class="btn-point" id="btn-point" disabled onclick="doPoint()">
            <div class="spinner" id="spinner"></div>
            <svg id="btn-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <span id="btn-text">Pointer ma présence</span>
        </button>

        <div class="result-box" id="result-box"></div>

        <a href="{{ route('dashboard.index') }}" class="back-link">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
            Retour au dashboard
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
let userLat = null;
let userLng = null;

const statusBox = document.getElementById('status-box');
const statusText = document.getElementById('status-text');
const btn = document.getElementById('btn-point');
const spinner = document.getElementById('spinner');
const btnIcon = document.getElementById('btn-icon');
const btnText = document.getElementById('btn-text');
const resultBox = document.getElementById('result-box');

function setStatus(type, text) {
    statusBox.className = 'status-box status-' + type;
    statusText.textContent = text;
}

if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        function(pos) {
            userLat = pos.coords.latitude;
            userLng = pos.coords.longitude;
            setStatus('found', 'Position récupérée ✓');
            btn.disabled = false;
        },
        function(err) {
            setStatus('error', "Localisation refusée. Veuillez l'autoriser.");
            btn.disabled = true;
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
    );
} else {
    setStatus('error', 'Géolocalisation non supportée.');
}

function doPoint() {
    if (!userLat || !userLng) { setStatus('error', 'Position non disponible.'); return; }

    btn.disabled = true;
    spinner.style.display = 'block';
    btnIcon.style.display = 'none';
    btnText.textContent = 'Pointage en cours...';
    resultBox.style.display = 'none';

    fetch('{{ route("attendance.process") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ latitude: userLat, longitude: userLng })
    })
    .then(r => r.json())
    .then(data => {
        spinner.style.display = 'none';
        btnIcon.style.display = 'block';
        if (data.success) {
            btnText.textContent = 'Pointer ma présence';
            resultBox.className = 'result-box result-success';
            resultBox.textContent = data.message;
            resultBox.style.display = 'block';
            btn.disabled = true;
        } else {
            btnText.textContent = 'Pointer ma présence';
            resultBox.className = 'result-box result-error';
            resultBox.textContent = data.error;
            resultBox.style.display = 'block';
            btn.disabled = false;
        }
    })
    .catch(() => {
        spinner.style.display = 'none';
        btnIcon.style.display = 'block';
        btnText.textContent = 'Pointer ma présence';
        resultBox.className = 'result-box result-error';
        resultBox.textContent = 'Erreur réseau. Réessayez.';
        resultBox.style.display = 'block';
        btn.disabled = false;
    });
}
</script>
@endsection