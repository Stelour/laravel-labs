
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
    <h2>{{ $persona ? "Список конкурсов персоны " .$persona->fio : "Неверный ID персоны" }}</h2>
    @if($persona)
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Наименование</th>
                <th>Дата проведения</th>
            </tr>
            @foreach($persona->konkursy as $kk)
                <tr>
                    <td>{{ $kk->id }}</td>
                    <td>{{ $kk->naimenovanie }}</td>
                    <td>{{ $kk->data_provedeniya }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</body>
</html>
