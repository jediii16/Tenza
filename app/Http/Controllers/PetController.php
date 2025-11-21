<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::all();
        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        return view('pets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'species' => 'required',
            'breed' => 'required',
            'age' => 'required|integer',
            'sex' => 'required',
            'owner_name' => 'required',
            'owner_contact' => 'required',
            'visit_reason' => 'required',
            'status' => 'required',
            'date_of_visit' => 'required|date',

        ]);

        Pet::create($request->all());
        return redirect()->route('pets.index');
    }

    public function edit($id)
    {
        $pet = Pet::findOrFail($id);
        return view('pets.edit', compact('pet'));
    }

    public function update(Request $request, $id)
    {
        $pet = Pet::findOrFail($id);
        $pet->update($request->all());
        return redirect()->route('pets.index');
    }

    public function destroy($id)
    {
        Pet::destroy($id);
        return redirect()->route('pets.index');
    }
}
