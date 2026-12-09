<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\Resource;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class HeroController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'perpage' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        return view('heroes', [
            'heroes' => Hero::query()
                ->orderBy('id')
                ->with(['coreSkillResourceA', 'coreSkillResourceS'])
                ->paginate($validated['perpage'] ?? 10)
                ->withQueryString(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        if (! Gate::allows('create-hero')) {
            return redirect()->route('heroes.index')->with('error', 'У вас нет разрешения на добавление героев.');
        }

        return view('hero_create', [
            'hero' => null,
            'resources' => Resource::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! Gate::allows('create-hero')) {
            return redirect()->route('heroes.index')->with('error', 'У вас нет разрешения на добавление героев.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:heroes,name'],
            'rarity' => ['required', 'integer', 'between:1,3'],
            'element' => ['required', 'integer', 'between:0,9'],
            'specialty' => ['required', 'integer', 'between:0,6'],
            'core_skill_resource_A_id' => ['required', 'integer', 'exists:resources,id'],
            'core_skill_resource_S_id' => ['required', 'integer', 'exists:resources,id'],
        ]);

        Hero::create($validated);

        return redirect()->route('heroes.index')->with('success', 'Герой успешно добавлен.');
    }

    public function edit(Hero $hero): View|RedirectResponse
    {
        if (! Gate::allows('modify-hero')) {
            return redirect()->route('heroes.index')->with('error', 'У вас нет разрешения на редактирование героев.');
        }

        return view('hero_edit', [
            'hero' => $hero,
            'resources' => Resource::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Hero $hero): RedirectResponse
    {
        if (! Gate::allows('modify-hero')) {
            return redirect()->route('heroes.index')->with('error', 'У вас нет разрешения на редактирование героев.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('heroes', 'name')->ignore($hero)],
            'rarity' => ['required', 'integer', 'between:1,3'],
            'element' => ['required', 'integer', 'between:0,9'],
            'specialty' => ['required', 'integer', 'between:0,6'],
            'core_skill_resource_A_id' => ['required', 'integer', 'exists:resources,id'],
            'core_skill_resource_S_id' => ['required', 'integer', 'exists:resources,id'],
        ]);

        $hero->update($validated);

        return redirect()->route('heroes.index')->with('success', 'Изменения героя сохранены.');
    }

    public function destroy(Hero $hero): RedirectResponse
    {
        if (! Gate::allows('destroy-hero')) {
            return redirect()->route('heroes.index')->with('error', 'У вас нет разрешения на удаление героев.');
        }

        $hero->delete();

        return redirect()->route('heroes.index')->with('success', 'Герой успешно удалён.');
    }
}
