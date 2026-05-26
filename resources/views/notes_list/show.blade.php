@extends('layouts.app')
@section('content')
<div class="page-wrap">
    <div class="page-banner">
        <p style="color:#93c5fd;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;margin-bottom:0.25rem;">Notes</p>
        <h1 style="font-size:1.75rem;font-weight:700;color:#fff;margin-bottom:0.25rem;">{{ $notesList->title }}</h1>
        <span style="display:inline-block;margin-top:0.5rem;background:rgba(255,255,255,0.15);color:#bfdbfe;font-size:0.75rem;padding:0.2rem 0.75rem;border-radius:999px;">📅 {{ $notesList->created_at->format('F d, Y') }}</span>
    </div>
    <div class="page-card">
        <div style="margin-bottom:1.5rem;">
            <p class="form-label" style="margin-bottom:0.75rem;">Content</p>
            <div style="background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:0.75rem;padding:1.25rem;color:#334155;font-size:0.95rem;line-height:1.75;white-space:pre-wrap;word-break:break-word;min-height:150px;">{{ $notesList->content }}</div>
        </div>
        <div style="display:flex;gap:0.75rem;padding-top:1rem;border-top:1px solid #f1f5f9;">
            <a href="{{ route('notes_list.edit', $notesList->id) }}" class="btn-primary">✏️ Edit Note</a>
            <a href="{{ route('notes_list.index') }}" class="btn-cancel">← Back to Notes</a>
        </div>
    </div>
</div>
@endsection