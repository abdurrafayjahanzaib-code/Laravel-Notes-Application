<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::latest()->get();
        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'body'  => 'required',
        ]);

        Note::create([
            'title'        => $request->title,
            'body'         => $request->body,
            'is_important' => $request->has('is_important'),
        ]);

        return redirect()->route('notes.index')
                         ->with('success', 'Note created successfully!');
    }

    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note)
    {
        $request->validate([
            'title' => 'required|max:255',
            'body'  => 'required',
        ]);

        $note->update([
            'title'        => $request->title,
            'body'         => $request->body,
            'is_important' => $request->has('is_important'),
        ]);

        return redirect()->route('notes.index')
                         ->with('success', 'Note updated successfully!');
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return redirect()->route('notes.index')
                         ->with('success', 'Note deleted!');
    }
}