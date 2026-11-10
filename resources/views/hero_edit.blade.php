<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZZZ Resource Tracker</title>
    <style>
        .is-invalid {
            color: red;
        }
    </style>
</head>
<body>
<h2>Редактирование героя</h2>

<form method="post" action="{{ url('heroes/' . $hero->id) }}">
    @csrf

    <label>Имя</label>
    <input type="text" name="name"
           value="@if(old('name')){{ old('name') }}@else{{ $hero->name }}@endif">

    @error('name')
        <div class="is-invalid">{{ $message }}</div>
    @enderror

    <br>

    <label for="rarity">Редкость</label>
    <select name="rarity">
        <option value="">Выберите редкость</option>
        <option value="3" @if(old('rarity') !== null ? old('rarity') == 3 : $hero->rarity == 3) selected @endif>S</option>
        <option value="2" @if(old('rarity') !== null ? old('rarity') == 2 : $hero->rarity == 2) selected @endif>A</option>
        <option value="1" @if(old('rarity') !== null ? old('rarity') == 1 : $hero->rarity == 1) selected @endif>B</option>
    </select>

    @error('rarity')
        <div class="is-invalid">{{ $message }}</div>
    @enderror

    <br>

    <label for="element">Элемент</label>
    <select name="element">
        <option value="">Выберите элемент</option>
        <option value="0" @if(old('element') !== null ? old('element') == 0 : $hero->element == 0) selected @endif>Физический</option>
        <option value="1" @if(old('element') !== null ? old('element') == 1 : $hero->element == 1) selected @endif>Остриё</option>
        <option value="2" @if(old('element') !== null ? old('element') == 2 : $hero->element == 2) selected @endif>Огонь</option>
        <option value="3" @if(old('element') !== null ? old('element') == 3 : $hero->element == 3) selected @endif>Лёд</option>
        <option value="4" @if(old('element') !== null ? old('element') == 4 : $hero->element == 4) selected @endif>Мороз</option>
        <option value="5" @if(old('element') !== null ? old('element') == 5 : $hero->element == 5) selected @endif>Электричество</option>
        <option value="6" @if(old('element') !== null ? old('element') == 6 : $hero->element == 6) selected @endif>Эфир</option>
        <option value="7" @if(old('element') !== null ? old('element') == 7 : $hero->element == 7) selected @endif>Аура-тушь</option>
        <option value="8" @if(old('element') !== null ? old('element') == 8 : $hero->element == 8) selected @endif>Ветер</option>
        <option value="9" @if(old('element') !== null ? old('element') == 9 : $hero->element == 9) selected @endif>Люмифлюкс</option>
    </select>

    @error('element')
        <div class="is-invalid">{{ $message }}</div>
    @enderror

    <br>

    <label for="specialty">Специальность</label>
    <select name="specialty">
        <option value="">Выберите специальность</option>
        <option value="0" @if(old('specialty') !== null ? old('specialty') == 0 : $hero->specialty == 0) selected @endif>Атака</option>
        <option value="1" @if(old('specialty') !== null ? old('specialty') == 1 : $hero->specialty == 1) selected @endif>Оглушение</option>
        <option value="2" @if(old('specialty') !== null ? old('specialty') == 2 : $hero->specialty == 2) selected @endif>Аномалия</option>
        <option value="3" @if(old('specialty') !== null ? old('specialty') == 3 : $hero->specialty == 3) selected @endif>Поддержка</option>
        <option value="4" @if(old('specialty') !== null ? old('specialty') == 4 : $hero->specialty == 4) selected @endif>Защита</option>
        <option value="5" @if(old('specialty') !== null ? old('specialty') == 5 : $hero->specialty == 5) selected @endif>Разрушение</option>
        <option value="6" @if(old('specialty') !== null ? old('specialty') == 6 : $hero->specialty == 6) selected @endif>Оружейник</option>
    </select>

    @error('specialty')
        <div class="is-invalid">{{ $message }}</div>
    @enderror

    <br>

    <label>Ресурс A</label>
    <select name="core_skill_resource_A_id">
        <option value="">Выберите ресурс</option>
        @foreach ($resources as $resource)
            <option value="{{ $resource->id }}"
                @if(old('core_skill_resource_A_id') !== null
                    ? old('core_skill_resource_A_id') == $resource->id
                    : $hero->core_skill_resource_A_id == $resource->id)
                    selected
                @endif>
                {{ $resource->name }}
            </option>
        @endforeach
    </select>

    @error('core_skill_resource_A_id')
        <div class="is-invalid">{{ $message }}</div>
    @enderror

    <br>

    <label>Ресурс S</label>
    <select name="core_skill_resource_S_id">
        <option value="">Выберите ресурс</option>
        @foreach ($resources as $resource)
            <option value="{{ $resource->id }}"
                @if(old('core_skill_resource_S_id') !== null
                    ? old('core_skill_resource_S_id') == $resource->id
                    : $hero->core_skill_resource_S_id == $resource->id)
                    selected
                @endif>
                {{ $resource->name }}
            </option>
        @endforeach
    </select>

    @error('core_skill_resource_S_id')
        <div class="is-invalid">{{ $message }}</div>
    @enderror

    <br>

    <input type="submit" value="Сохранить изменения">
</form>

</body>
</html>
