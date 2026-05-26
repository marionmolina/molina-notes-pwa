@extends('layouts.app')
@section('content')
<div class="page-wrap">
    <div class="page-banner">
        <p style="color:#93c5fd;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;margin-bottom:0.25rem;">Notes</p>
        <h1 style="font-size:1.75rem;font-weight:700;color:#fff;margin-bottom:0.25rem;">Edit Note</h1>
        <span style="display:inline-block;margin-top:0.5rem;background:rgba(255,255,255,0.15);color:#bfdbfe;font-size:0.75rem;padding:0.2rem 0.75rem;border-radius:999px;">📌 {{ $notesList->title }}</span>
    </div>
    <div class="page-card">
        @if($errors->any())
            <div id="alert-error" class="alert-error">
                <div>❌ <strong>Please fix the following:</strong>
                    <ul style="margin-top:0.35rem;padding-left:1.25rem;list-style:disc;">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
                <button onclick="document.getElementById('alert-error').remove()" class="alert-close" style="color:#dc2626;">&times;</button>
            </div>
        @endif
        <form action="{{ route('notes_list.update', $notesList->id) }}" method="POST" style="max-width:600px;">
            @csrf
            @method('PUT')
            <div style="margin-bottom:1.25rem;">
                <label class="form-label">Title</label>
                <input type="text" name="title" value="{{ old('title', $notesList->title) }}" required class="form-input {{ $errors->has('title') ? 'error' : '' }}">
                @error('title')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.3rem;">{{ $message }}</p>@enderror
            </div>
            <div style="margin-bottom:1.5rem;">
                <label class="form-label">Content</label>
                <textarea name="content" rows="6" required class="form-input {{ $errors->has('content') ? 'error' : '' }}" style="resize:vertical;">{{ old('content', $notesList->content) }}</textarea>
                @error('content')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.3rem;">{{ $message }}</p>@enderror
            </div>
            <div style="display:flex;gap:0.75rem;padding-top:1rem;border-top:1px solid #f1f5f9;">
                <button type="submit" class="btn-primary">💾 Update Note</button>
                <a href="{{ route('notes_list.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection