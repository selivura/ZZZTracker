<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZZZ Resource Tracker</title>
    <style> .is-invalid {color: red}</style>
</head>
<body>
<h2>Добавление героя</h2>
<form method="post" action={{ url('heroes') }}>
    @csrf
    <label>Имя</label>
    <input type="text" name="name" value="{{ old('name') }}">
    @error('name')
    <div class="is-invalid"> {{ $message }}</div>
    @enderror
<br>
    <label for="rarity">Редкость</label>
    <select name="rarity" value="{{ old('rarity') }}">
        <option value="">Выберите редкость</option>
        <option value="3">S</option>
        <option value="2">A</option>
        <option value="1">B</option>
    </select>
    @error('element')
    <div class="is-invalid"> {{ $message }}</div>
    @enderror
<br>
    <label for="element">Элемент</label>
    <select name="element" value="{{ old('element') }}">
        <option value="">Выберите элмент</option>
        <option value="0">Физический</option>
        <option value="1">Остриё</option>
        <option value="2">Огонь</option>
        <option value="3">Лед</option>
        <option value="4">Мороз</option>
        <option value="5">Электричество</option>
        <option value="6">Эфир</option>
        <option value="7">Аура-тушь</option>
        <option value="8">Ветер</option>
        <option value="9">Люмифлюкс</option>
    </select>
    @error('element')
    <div class="is-invalid"> {{ $message }}</div>
    @enderror
<br>
    <label>Специальность</label>
    <label for="specialty">Специальность</label>
    <select name="specialty" value="{{ old('specialty') }}">
        <option value="">Выберите специальность</option>
        <option value="0">Атака</option>
        <option value="1">Оглушение</option>
        <option value="2">Аномалия</option>
        <option value="3">Поддержка</option>
        <option value="4">Защита</option>
        <option value="5">Разрушение</option>
        <option value="6">Оружейник</option>
    </select>
    @error('specialty')
    <div class="is-invalid"> {{ $message }}</div>
    @enderror
<br>
    <label>Ресурс A</label>
    <select name="core_skill_resource_A_id">
        <option value="">Выберите ресурс</option>
        @foreach ($resources as $resource)
            <option value="{{ $resource->id }}"
                @if (old('core_skill_resource_A_id') == $resource->id) selected @endif>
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
                @if (old('core_skill_resource_S_id') == $resource->id) selected @endif>
                {{ $resource->name }}
            </option>
        @endforeach
    </select>

    @error('core_skill_resource_S_id')
        <div class="is-invalid">{{ $message }}</div>
    @enderror
<br>
    <input type="submit">
</form>
</body>
</html>
