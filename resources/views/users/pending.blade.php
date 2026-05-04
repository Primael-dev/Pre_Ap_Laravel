@extends('layouts.app')

@section('title', "Demandes d'inscription — Présence App")

@section('styles')
<style>
    .page-header { margin-bottom: 1.5rem; }
    .page-header h1 { font-size: 1.3rem; font-weight: 700; letter-spacing: -0.02em; }
    .page-header p { color: var(--muted); font-size: 0.85rem; margin-top: 0.15rem; }

    .alert { padding: 0.75rem 1rem; border-radius: var(--radius-sm); margin-bottom: 1rem; font-size: 0.85rem; font-weight: 500; border: 1px solid; }
    .alert-success { background: var(--success-light); color: #2E9E56; border-color: #B7E8C8; }
    .alert-error { background: var(--danger-light); color: var(--danger); border-color: #F5C6C6; }

    .card { background: var(--surface); border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow); overflow: hidden; }
    .table-responsive { width: 100%; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; min-width: 650px; }
    th { padding: 0.85rem 1.2rem; text-align: left; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--muted); background: #F7F8F9; border-bottom: 1px solid var(--border); font-family: 'DM Sans', sans-serif; }
    td { padding: 1rem 1.2rem; font-size: 0.875rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: #FAFAFA; }

    .emp-profile { display: flex; align-items: center; gap: 0.8rem; }
    .emp-avatar { width: 36px; height: 36px; border-radius: var(--radius-sm); background: var(--primary-light); color: var(--primary-dark); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem; flex-shrink: 0; }
    .emp-name { font-weight: 600; color: var(--text); display: block; font-size: 0.875rem; }
    .emp-email { font-size: 0.78rem; color: var(--muted); }

    .badge-pending { background: #FFFBEB; color: #D97706; padding: 3px 10px; border-radius: 6px; font-size: 0.72rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.3rem; border: 1px solid #FDE68A; }

    .action-container { display: flex; gap: 0.5rem; }
    .btn-action { padding: 0.45rem 0.9rem; border-radius: 6px; border: none; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 0.82rem; cursor: pointer; display: flex; align-items: center; gap: 0.4rem; transition: all 0.15s; }
    .btn-approve { background: var(--success); color: white; }
    .btn-approve:hover { opacity: 0.9; }
    .btn-reject { background: var(--danger-light); color: var(--danger); border: 1px solid #F5C6C6; }
    .btn-reject:hover { background: var(--danger); color: white; }

    .empty-state { text-align: center; padding: 4rem 2rem; color: var(--muted); }
    .empty-icon { width: 52px; height: 52px; background: var(--success-light); color: #2E9E56; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; }
    .empty-state h3 { font-size: 1rem; font-weight: 700; color: var(--text); margin-bottom: 0.3rem; }
    .empty-state p { font-size: 0.85rem; }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Demandes d'inscription</h1>
    <p>Validez les nouveaux membres pour leur donner accès à la plateforme</p>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Candidat</th>
                    <th>Département</th>
                    <th>Téléphone</th>
                    <th>Statut</th>
                    <th>Décision</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pending_users as $user)
                <tr>
                    <td>
                        <div class="emp-profile">
                            <div class="emp-avatar">{{ $user->first_name[0] }}{{ $user->last_name[0] }}</div>
                            <div>
                                <span class="emp-name">{{ $user->full_name }}</span>
                                <span class="emp-email">{{ $user->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td style="color:var(--muted);font-size:0.85rem;">{{ $user->department ?? 'Non spécifié' }}</td>
                    <td style="color:var(--muted);font-size:0.85rem;">{{ $user->phone ?? '—' }}</td>
                    <td>
                        <span class="badge-pending">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            En attente
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('users.approve', $user->id) }}" class="action-container">
                            @csrf
                            <button name="action" value="approve" class="btn-action btn-approve">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                                Approuver
                            </button>
                            <button name="action" value="reject" class="btn-action btn-reject">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>
                                Refuser
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
                            </div>
                            <h3>Tout est à jour !</h3>
                            <p>Aucune demande d'inscription en attente.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection