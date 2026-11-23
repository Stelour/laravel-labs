
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
    <h2>{{ $kriteriy ? "Критерий " .$kriteriy->naimenovanie_kriteriya : "Неверный ID критерия" }}</h2>
    @if($kriteriy)
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Наименование</th>
                <th>Максимальный балл</th>
                <th>Конкурс</th>
            </tr>
            <tr>
                <td>{{ $kriteriy->id }}</td>
                <td>{{ $kriteriy->naimenovanie_kriteriya }}</td>
                <td>{{ $kriteriy->maksimalnyy_ball }}</td>
                <td>{{ $kriteriy->konkurs->naimenovanie }}</td>
            </tr>
        </table>
    @endif
</body>
</html>
