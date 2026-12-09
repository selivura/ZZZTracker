<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class HeroController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $perpage = $request->perpage ?? 2;

        return view('heroes', [
            'heroes' => Hero::paginate($perpage)->withQueryString()
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('heroes', [
            'heroes'=> Hero::all()->where('id', $id)->first()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(! Gate::allows('create-hero'))
        {
            return redirect('/error')->with('message', 'У вас нет разрешения на добавление новых героев.');
        }
        return view('hero_create', ['resources' => Resource::all()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(! Gate::allows('create-hero'))
        {
            return redirect('/error')->with('message', 'У вас нет разрешения на добавление новых героев.');
        }
        $validated = $request->validate([
            'name'=> 'required|unique:heroes|max:255',
            'rarity' => 'required|integer',
            'element' => 'required|integer',
            'specialty' => 'required|integer',
            'core_skill_resource_A_id' => 'required|integer|exists:resources,id',
            'core_skill_resource_S_id' => 'required|integer|exists:resources,id',
        ]);

        $hero = new Hero($validated);
        $hero->save();

        return redirect('/heroes');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if(! Gate::allows('modify-hero'))
        {
            return redirect('/error')->with('message', 'У вас нет разрешения на редактирование героев.');
        }
        return view('hero_edit', [
            'hero' => Hero::all()->where('id', $id)->first(),
            'resources' => Resource::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if(! Gate::allows('modify-hero'))
        {
            return redirect('/error')->with('message', 'У вас нет разрешения на редактирование героев.');
        }
        $hero = Hero::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|unique:heroes,name,' . $hero->id . '|max:255',
            'rarity' => 'required|integer',
            'element' => 'required|string',
            'specialty' => 'required|string',
            'core_skill_resource_A_id' => 'required|integer|exists:resources,id',
            'core_skill_resource_S_id' => 'required|integer|exists:resources,id'
        ]);

        $hero->update($validated);

        return redirect('/heroes');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if(! Gate::allows('destroy-hero'))
        {
            return redirect('/error')->with('message', 'У вас нет разрешения на удаление героев.');
        }
        Hero::destroy($id);
        return redirect('/heroes');
    }
}
