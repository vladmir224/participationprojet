<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Participant;
use Illuminate\Support\Str;

class ParticipantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $participants = Participant::withCount('attendances')->get();
        return view('participants.index', compact('participants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('participants.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'type' => 'required|in:candidat,visiteur',
            'name' => 'required|string|max:255',
        ];

        if ($request->type === 'candidat') {
            $rules['email'] = 'required|string|email|max:255|unique:participants';
            $rules['project_name'] = 'required|string|max:255';
            $rules['category'] = 'required|string|max:255';
            $rules['project_description'] = 'nullable|string';
        } else {
            $rules['firstname'] = 'required|string|max:255';
            $rules['function'] = 'required|string|max:255';
            $rules['email'] = 'nullable|string|email|max:255|unique:participants';
        }

        $validated = $request->validate($rules);
        $validated['qr_token'] = Str::random(40);
        $validated['type'] = $request->type;
        $validated['firstname'] = $request->firstname;
        $validated['function'] = $request->function;

        Participant::create($validated);

        return redirect()->route('participants.index')
            ->with('success', 'Participant enregistré avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Participant $participant)
    {
        return view('participants.show', compact('participant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Participant $participant)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Action non autorisée.');
        }
        return view('participants.edit', compact('participant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Participant $participant)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Action non autorisée.');
        }

        $rules = [
            'type' => 'required|in:candidat,visiteur',
            'name' => 'required|string|max:255',
        ];

        if ($request->type === 'candidat') {
            $rules['email'] = 'required|string|email|max:255|unique:participants,email,' . $participant->id;
            $rules['project_name'] = 'required|string|max:255';
            $rules['category'] = 'required|string|max:255';
            $rules['project_description'] = 'nullable|string';
        } else {
            $rules['firstname'] = 'required|string|max:255';
            $rules['function'] = 'required|string|max:255';
            $rules['email'] = 'nullable|string|email|max:255|unique:participants,email,' . $participant->id;
        }

        $validated = $request->validate($rules);
        $validated['type'] = $request->type;
        $validated['firstname'] = $request->firstname;
        $validated['function'] = $request->function;

        $participant->update($validated);

        return redirect()->route('participants.index')
            ->with('success', 'Informations du participant mises à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Participant $participant)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Action non autorisée.');
        }
        $participant->delete();

        return redirect()->route('participants.index')
            ->with('success', 'Participant supprimé.');
    }
}
