@extends('layouts.app')

@section('title', 'Gestion des employés — Présence App')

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
    table { width: 100%; border-collapse: collapse; min-width: 750px; }
    th { padding: 0.85rem 1.2rem; text-align: left; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--muted); background: #F7F8F9; border-bottom: 1px solid var(--border); font-family: 'DM Sans', sans-serif; }
    td { padding: 0.9rem 1.2rem; font-size: 0.875rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: #FAFAFA; }

    .emp-profile { display: flex; align-items: center; gap: 0.8rem; }
    .emp-avatar { width: 36px; height: 36px; border-radius: var(--radius-sm); background: var(--primary-light); color: var(--primary-dark); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem; flex-shrink: 0; }
    .emp-name { font-weight: 600; color: var(--text); display: block; font-size: 0.875rem; }
    .emp-email { font-size: 0.78rem; color: var(--muted); }

    .badge { display: inline-flex; align-items: center; gap: 0.3rem; padding: 3px 10px; border-radius: 6px; font-size: 0.72rem; font-weight: 600; }
    .badge-admin { background: #F5F3FF; color: #8B5CF6; }
    .badge-manager { background: #FFFBEB; color: #D97706; }
    .badge-employee { background: var(--success-light); color: #2E9E56; }

    .actions-cell { display: flex; gap: 0.4rem; align-items: center; }
    select { padding: 0.4rem 0.65rem; border-radius: 6px; border: 1.5px solid var(--border); font-family: 'DM Sans', sans-serif; font-size: 0.82rem; font-weight: 500; background: white; outline: none; cursor: pointer; transition: border-color 0.2s; color: var(--text); }
    select:focus { border-color: var(--primary-dark); }

    .btn-icon { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 6px; border: none; cursor: pointer; transition: all 0.15s; }
    .btn-save { background: var(--primary-light); color: var(--primary-dark); }
    .btn-save:hover { background: var(--primary); color: var(--text); }
    .btn-delete { background: var(--danger-light); color: var(--danger); }
    .btn-delete:hover { background: var(--danger); color: white; }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.45); backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center; z-index: 1000; }
    .modal-overlay.active { display: flex; }
    .modal { background: white; border-radius: var(--radius-lg); padding: 2rem; max-width: 360px; width: 90%; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
    .modal-icon { width: 48px; height: 48px; background: var(--danger-light); color: var(--danger); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; }
    .modal h3 { font-size: 1rem; font-weight: 700; margin-bottom: 0.5rem; }
    .modal p { color: var(--muted); margin-bottom: 1.5rem; font-size: 0.875rem; line-height: 1.5; }
    .modal-btns { display: flex; gap: 0.75rem; }
    .modal-btns button, .modal-btns form { flex: 1; }
    .btn-modal { width: 100%; padding: 0.65rem; border-radius: var(--radius-sm); border: none; font-weight: 600; font-family: 'DM Sans', sans-serif; cursor: pointer; font-size: 0.875rem; }
    .btn-cancel { background: var(--bg); color: var(--muted); }
    .btn-cancel:hover { background: var(--border); }
    .btn-confirm { background: var(--danger); color: white; }
    .btn-confirm:hover { opacity: 0.9; }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Gestion des employés</h1>
    <p>Pilotez les accès et rôles de votre équipe</p>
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
                    <th>Membre</th>
                    <th>Département</th>
                    <th>Contact</th>
                    <th>Rôle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td>
                        <div class="emp-profile">
                            <div class="emp-avatar">{{ $u->first_name[0] }}{{ $u->last_name[0] }}</div>
                            <div>
                                <span class="emp-name">{{ $u->full_name }}</span>
                                <span class="emp-email">{{ $u->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td style="color:var(--muted);font-size:0.85rem;">{{ $u->department ?? 'Non assigné' }}</td>
                    <td style="color:var(--muted);font-size:0.85rem;">{{ $u->phone ?? '—' }}</td>
                    <td>
                        @if($u->role === 'admin')
                            <span class="badge badge-admin">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                Admin
                            </span>
                        @elseif($u->role === 'manager')
                            <span class="badge badge-manager">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                Manager
                            </span>
                        @else
                            <span class="badge badge-employee">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                Employé
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($u->id !== auth()->id())
                        <div class="actions-cell">
                            <form method="POST" action="{{ route('users.promote', $u->id) }}" style="display:flex;gap:0.4rem;">
                                @csrf
                                <select name="role">
                                    <option value="employee" {{ $u->role === 'employee' ? 'selected' : '' }}>Employé</option>
                                    <option value="manager" {{ $u->role === 'manager' ? 'selected' : '' }}>Manager</option>
                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                <button type="submit" class="btn-icon btn-save" title="Enregistrer">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                                </button>
                            </form>
                            <button class="btn-icon btn-delete" onclick="confirmDelete('{{ $u->id }}', '{{ $u->full_name }}')" title="Supprimer">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                            </button>
                        </div>
                        @else
                            <span style="font-size:0.78rem;color:var(--muted);font-style:italic;">Vous</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:3rem;color:var(--muted);font-size:0.875rem;">Aucun employé trouvé.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal-overlay" id="modal">
    <div class="modal">
        <div class="modal-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <h3>Confirmer la suppression</h3>
        <p id="modal-text">Voulez-vous vraiment supprimer cet employé ?</p>
        <div class="modal-btns">
            <button class="btn-modal btn-cancel" onclick="closeModal()">Annuler</button>
            <form id="delete-form" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-modal btn-confirm">Supprimer</button>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function confirmDelete(id, name) {
    document.getElementById('modal-text').innerHTML = `Supprimer <strong>${name}</strong> ?<br>Cette action est irréversible.`;
    document.getElementById('delete-form').action = `/users/${id}`;
    document.getElementById('modal').classList.add('active');
}
function closeModal() {
    document.getElementById('modal').classList.remove('active');
}
</script>
@endsection