<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZZZ Resource Tracker</title>
</head>
<body>
    <h2>
        {{ $resource ? "Список героев, использующих ресурс ".$resource->name : "Неверный ID ресурса" }}
    </h2>

    @if ($resource)
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Имя</th>
                    <th>Элемент</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($resource->heroesUsingResourceA as $hero)
                    <tr>
                        <td>{{ $hero->id }}</td>
                        <td>{{ $hero->name }}</td>
                        <td>{{ $hero->element }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
