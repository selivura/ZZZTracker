<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZZZ Resource Tracker</title>
</head>
<body>
 <h2>Список героев</h2>
 <table border="1">
    <tr>
        <td>id</td>
        <td>Имя</td>
        <td>Элемент</td>
        <td>Ресурс A</td>
        <td>Ресурс S</td>
    </tr>
    @foreach ($heroes as $hero)
        <tr>
            <td>{{ $hero->id }}</td>
            <td>{{ $hero->name }}</td>
            <td>{{ $hero->element }}</td>
            <td>{{ $hero->coreSkillResourceA->name }}</td>
            <td>{{ $hero->coreSkillResourceS->name }}</td>
        </tr>
    @endforeach
    </table>
</body>
</html>
