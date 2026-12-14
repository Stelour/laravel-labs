<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteriy;
use App\Models\Konkurs;
use Illuminate\Support\Facades\Gate;

class KriteriyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perpage = $request->perpage ?? 2;
        return view('kriteriy', [
            'kriteriy' => Kriteriy::paginate($perpage)->withQueryString()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kriteriy_create', [
            'konkursy' => Konkurs::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'naimenovanie_kriteriya' => 'required|max:255',
            'maksimalnyy_ball' => 'required|integer',
            'id_konkursa' => 'integer'
        ]);
        $kriteriy = new Kriteriy();
        $kriteriy->naimenovanie_kriteriya = $validated['naimenovanie_kriteriya'];
        $kriteriy->maksimalnyy_ball = $validated['maksimalnyy_ball'];
        $kriteriy->id_konkursa = $validated['id_konkursa'];
        $kriteriy->save();
        return redirect('/kriteriy')->withErrors([
            'success' => 'Критерий ' . $kriteriy->naimenovanie_kriteriya . ' успешно добавлен',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('kriteriy_show', [
            'kriteriy' => Kriteriy::all()->where('id', $id)->first()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('kriteriy_edit', [
            'kriteriy' => Kriteriy::all()->where('id', $id)->first(),
            'konkursy' => Konkurs::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (!Gate::allows('update-kriteriy', Kriteriy::all()->where('id', $id)->first())) {
            return redirect('/error')->with('message', 'У вас нет разрешения на редактирование критерия номер ' . $id);
        }

        $validated = $request->validate([
            'naimenovanie_kriteriya' => 'required|max:255',
            'maksimalnyy_ball' => 'required|integer',
            'id_konkursa' => 'integer'
        ]);
        $kriteriy = Kriteriy::all()->where('id', $id)->first();
        $kriteriy->naimenovanie_kriteriya = $validated['naimenovanie_kriteriya'];
        $kriteriy->maksimalnyy_ball = $validated['maksimalnyy_ball'];
        $kriteriy->id_konkursa = $validated['id_konkursa'];
        $kriteriy->save();
        return redirect('/kriteriy')->withErrors([
            'success' => 'Критерий ' . $kriteriy->naimenovanie_kriteriya . ' успешно отредактирован',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (!Gate::allows('destroy-kriteriy', Kriteriy::all()->where('id', $id)->first())) {
            return redirect('/error')->with('message', 'У вас нет разрешения на удаление критерия номер ' . $id);
        }

        Kriteriy::destroy($id);
        return redirect('/kriteriy')->withErrors([
            'success' => 'Критерий успешно удалён/',
        ]);
    }
}
