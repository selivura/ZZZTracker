<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZZZ Resource Tracker</title>
</head>
<body>
    <h2>
        {{ $user ? "Список ресурсов пользователя ".$user->name : "Неверный ID пользователя" }}
    </h2>

    @if ($user)
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Имя</th>
                    <th>Кол-во</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($user->resources as $resource)
                    <tr>
                        <td>{{ $resource->id }}</td>
                        <td>{{ $resource->name }}</td>
                        <td>{{ $resource->quantity }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
