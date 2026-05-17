<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registeration;

class RegisterationController extends Controller
{
    public function index()
    {
        $registerations = Registeration::all();
        return view('registerations.index', compact('registerations'));
    }
    public function create()
    {
        return view('registerations.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'sex' => 'required',
            'address' => 'required',
        ]);

        Registeration::create($request->all());
        return redirect()->route('registerations.index');
    }
    public function show(Registeration $registeration)
    {
        return view('registerations.show', compact('registeration'));
    }
    public function edit(Registeration $registeration)
    {
        return view('registerations.edit', compact('registeration'));
    }   
    public function update(Request $request, Registeration $registeration)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'sex' => 'required',
            'address' => 'required',
        ]);

        $registeration->update($request->all());
        return redirect()->route('registerations.index');
    }
    public function destroy(Registeration $registeration)
    {
        $registeration->delete();
        return redirect()->route('registerations.index');
    }   

}
