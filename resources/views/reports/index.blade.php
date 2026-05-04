@extends('layouts.app')

@section('title', 'Rapports — Présence App')

@section('styles')
<style>
    .page-header { margin-bottom: 1.5rem; }
    .page-header h1 { font-size: 1.3rem; font-weight: 700; letter-spacing: -0.02em; }
    .page-header p { color: var(--muted); font-size: 0.85rem; margin-top: 0.15rem; }

    .alert { padding: 0.75rem 1rem; border-radius: var(--radius-sm); margin-bottom: 1rem; font-size: 0.85rem; font-weight: 500; border: 1px solid; }
    .alert-success { background: var(--success-light); color: #2E9E56; border-color: #B7E8C8; }
    .alert-error { background: var(--danger-light); color: var(--danger); border-color: #F5C6C6; }

    .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow); padding: 2rem; max-width: 620px; }
    .card h2 { font-size: 0.95rem; font-weight: 700; color: var(--text); margin-bottom: 1.2rem; }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem; }
    .form-group { display: flex; flex-direction: column; gap: 0.4rem; }
    label { font-size: 0.78rem; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.06em; }

    select {
        padding: 0.7rem 0.9rem;
        border-radius: var(--radius-sm);
        border: 1.5px solid var(--border);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.875rem;
        color: var(--text);
        background: #FAFAFA;
        outline: none;
        transition: border-color 0.2s;
        cursor: pointer;
    }
    select:focus { border-color: var(--primary-dark); box-shadow: 0 0 0 3px rgba(9,200,234,0.15); background: white; }

    .export-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .export-btn {
        display: flex; align-items: center; gap: 0.8rem;
        padding: 1rem 1.2rem;
        border-radius: var(--radius-md);
        border: 1.5px solid var(--border);
        background: white;
        color: var(--text);
        text-decoration: none;
        font-size: 0.875rem; font-weight: 600;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        transition: all 0.15s;
    }
    .export-btn:hover { border-color: var(--primary-dark); background: var(--primary-light); color: var(--primary-dark); }
    .export-icon { width: 36px; height: 36px; border-radius: var(--radius-sm); background: var(--primary-light); display: flex; align-items: center; justify-content: center; color: var(--primary-dark); flex-shrink: 0; }

    @media (max-width: 600px) {
        .form-row { grid-template-columns: 1fr; }
        .export-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Exports & Rapports</h1>
    <p>Exportez les présences par mois et par année</p>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="card">
    <h2>Sélectionner la période</h2>

    <div class="form-row">
        <div class="form-group">
            <label>Mois</label>
            <select id="mois">
                @foreach(['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'] as $i => $nom)
                    <option value="{{ $i + 1 }}" {{ $mois == $i + 1 ? 'selected' : '' }}>{{ $nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Année</label>
            <select id="annee">
                @for($y = now()->year; $y >= now()->year - 3; $y--)
                    <option value="{{ $y }}" {{ $annee == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
    </div>

    <div class="export-grid">
        <a href="#" id="btn-excel" class="export-btn">
            <div class="export-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h2m4 0h2M8 17h8"/></svg>
            </div>
            Exporter en Excel
        </a>
        <a href="#" id="btn-csv" class="export-btn">
            <div class="export-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
            </div>
            Exporter en CSV
        </a>
    </div>
</div>

@endsection

@section('scripts')
<script>
function buildUrl(base) {
    const mois = document.getElementById('mois').value;
    const annee = document.getElementById('annee').value;
    return `${base}?mois=${mois}&annee=${annee}`;
}
document.getElementById('btn-excel').addEventListener('click', function(e) {
    e.preventDefault();
    window.location.href = buildUrl('{{ route("reports.excel") }}');
});
document.getElementById('btn-csv').addEventListener('click', function(e) {
    e.preventDefault();
    window.location.href = buildUrl('{{ route("reports.csv") }}');
});
</script>
@endsection