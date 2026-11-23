
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
    <h2>{{ $konkurs ? "Список критериев конкурса " .$konkurs->naimenovanie : "Неверный ID конкурса" }}</h2>
    @if($konkurs)
        <h3>Критерии конкурса:</h3>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Наименование</th>
                <th>Максимальный балл</th>
            </tr>
            @foreach($konkurs->kriteriy as $kk)
                <tr>
                    <td>{{ $kk->id }}</td>
                    <td>{{ $kk->naimenovanie_kriteriya }}</td>
                    <td>{{ $kk->maksimalnyy_ball }}</td>
                </tr>
            @endforeach
        </table>
        <h3>Участники конкурса:</h3>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>ФИО</th>
                <th>Дата рождения</th>
            </tr>
            @foreach($konkurs->uchastniki as $kk)
                <tr>
                    <td>{{ $kk->id }}</td>
                    <td>{{ $kk->fio }}</td>
                    <td>{{ $kk->data_rozhdeniya }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</body>
</html>
