@extends('layouts.app')
@section('content')
<div class="page-wrap">
    <div class="page-banner">
        <p style="color:#93c5fd;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;margin-bottom:0.25rem;">My Workspace</p>
        <h1 style="font-size:1.75rem;font-weight:700;color:#fff;margin-bottom:0.25rem;">Notes List</h1>
        <p style="color:#93c5fd;font-size:0.875rem;">Manage and organize all your notes in one place.</p>
    </div>
    <div class="page-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;">
            <p style="color:#94a3b8;font-size:0.875rem;">All your notes are listed below.</p>
            <a href="{{ route('notes_list.create') }}" class="btn-primary">+ Add New Note</a>
        </div>
        @if(session('success'))
            <div id="alert-success" class="alert-success">
                <span>✅ {{ session('success') }}</span>
                <button onclick="document.getElementById('alert-success').remove()" class="alert-close" style="color:#16a34a;">&times;</button>
            </div>
        @endif
        @if($errors->any())
            <div id="alert-error" class="alert-error">
                <span>❌ Please fix the errors in the form.</span>
                <button onclick="document.getElementById('alert-error').remove()" class="alert-close" style="color:#dc2626;">&times;</button>
            </div>
        @endif
        <form method="GET" action="{{ route('notes_list.index') }}" style="display:flex;gap:0.5rem;margin-bottom:1.25rem;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍  Search by title or content..." class="search-input">
            <button type="submit" class="btn-primary">Search</button>
            @if(request('search'))
                <a href="{{ route('notes_list.index') }}" class="btn-cancel">Clear</a>
            @endif
        </form>
        <div style="overflow-x:auto;border-radius:12px;border:1px solid #f1f5f9;">
            <table class="notes-table">
                <thead>
                    <tr>
                        <th style="width:56px;">ID</th>
                        <th>Title</th>
                        <th>Preview</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notes as $note)
                        <tr>
                            <td style="color:#94a3b8;font-family:monospace;font-size:0.8rem;">#{{ $note->id }}</td>
                            <td style="font-weight:600;color:#1e293b;">{{ $note->title }}</td>
                            <td style="color:#64748b;font-size:0.8rem;font-style:italic;">{{ Str::limit($note->content, 60) }}</td>
                            <td style="color:#94a3b8;font-size:0.8rem;">{{ $note->created_at->format('M d, Y') }}</td>
                            <td>
                                <div style="display:flex;gap:0.5rem;">
                                    <a href="{{ route('notes_list.show', $note->id) }}" class="btn-view">👁️ View</a>
                                    <a href="{{ route('notes_list.edit', $note->id) }}" class="btn-edit">✏️ Edit</a>
                                    <form action="{{ route('notes_list.destroy', $note->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete(this)" class="btn-delete">🗑️ Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:#94a3b8;padding:3rem;font-style:italic;font-size:0.875rem;">
                                {{ request('search') ? '🔍 No notes matched your search.' : '📭 No notes yet. Add one!' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="delete-modal" class="modal-overlay" style="display:none;">
    <div class="modal-box">
        <div style="font-size:3rem;margin-bottom:0.75rem;">🗑️</div>
        <h2 style="font-size:1.1rem;font-weight:700;color:#1e293b;margin-bottom:0.4rem;">Delete this note?</h2>
        <p style="color:#94a3b8;font-size:0.85rem;margin-bottom:1.5rem;">This action cannot be undone.</p>
        <div style="display:flex;justify-content:center;gap:0.75rem;">
            <button onclick="closeModal()" class="btn-cancel">Cancel</button>
            <button id="confirm-delete-btn" style="background:#ef4444;color:#fff;padding:0.6rem 1.5rem;border-radius:0.75rem;font-weight:600;font-size:0.875rem;border:none;cursor:pointer;">Yes, Delete</button>
        </div>
    </div>
</div>
<script>
    let formToSubmit = null;
    function confirmDelete(btn) { formToSubmit = btn.closest('form'); document.getElementById('delete-modal').style.display = 'flex'; }
    function closeModal() { document.getElementById('delete-modal').style.display = 'none'; formToSubmit = null; }
    document.getElementById('confirm-delete-btn').addEventListener('click', function () { if (formToSubmit) formToSubmit.submit(); });
    document.getElementById('delete-modal').addEventListener('click', function (e) { if (e.target === this) closeModal(); });
</script>
@endsection