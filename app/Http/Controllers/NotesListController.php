<?php

namespace App\Http\Controllers;

use App\Models\NotesList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotesListController extends Controller
{
    public function index()
    {
        $notes = NotesList::where('user_id', Auth::id())->oldest()->get();
        return view('notes_list.index', compact('notes'));
    }

    public function create()
    {
        return view('notes_list.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|max:255',
            'content' => 'required',
        ]);

        NotesList::create([
            'user_id' => Auth::id(),
            'title'   => $request->input('title'),
            'content' => $request->input('content'),
        ]);

        return redirect()->route('notes_list.index')->with('success', 'Note added successfully!');
    }

    public function show(NotesList $notesList)
    {
        abort_if($notesList->user_id !== Auth::id(), 403);
        return view('notes_list.show', compact('notesList'));
    }

    public function edit(NotesList $notesList)
    {
        abort_if($notesList->user_id !== Auth::id(), 403);
        return view('notes_list.edit', compact('notesList'));
    }

    public function update(Request $request, NotesList $notesList)
    {
        abort_if($notesList->user_id !== Auth::id(), 403);

        $request->validate([
            'title'   => 'required|max:255',
            'content' => 'required',
        ]);

        $notesList->update($request->only('title', 'content'));
        return redirect()->route('notes_list.index')->with('success', 'Note updated successfully!');
    }

    public function destroy(NotesList $notesList)
    {
        abort_if($notesList->user_id !== Auth::id(), 403);
        $notesList->delete();
        return redirect()->route('notes_list.index')->with('success', 'Note deleted successfully!');
    }
}