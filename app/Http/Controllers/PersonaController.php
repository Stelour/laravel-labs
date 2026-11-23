<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;

class PersonaController extends Controller
{
    public function show(string $id) {
        return view('persona_show', [
            'persona' => Persona::all()->where('id', $id)->first()
        ]);
    }
}
