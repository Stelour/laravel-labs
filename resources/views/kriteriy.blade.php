<!-- 
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
    <h2>Список критериев</h2>
    <a href="{{ url('kriteriy/create') }}">Добавить критерий</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>ID конкурса</th>
            <th>Наименование</th>
            <th>Максимальный балл</th>
            <th>Действия</th>
        </tr>
        @foreach ($kriteriy as $kk)
            <tr>
                <td>{{ $kk->id }}</td>
                <td>{{ $kk->id_konkursa }}</td>
                <td>{{ $kk->naimenovanie_kriteriya }}</td>
                <td>{{ $kk->maksimalnyy_ball }}</td>
                <td>
                    <a href="{{ url('kriteriy/destroy/'.$kk->id) }}">Удалить</a>
                    <a href="{{ url('kriteriy/edit/'.$kk->id) }}">Редактировать</a>
                </td>
            </tr>
        @endforeach
    </table>
    {{ $kriteriy->links() }}
</body>
</html> -->

@extends('layout')
@section('content')

<div class="container">
    <h2>Список критериев</h2>

    <a class="btn btn-primary mb-3" href="{{ url('kriteriy/create') }}">
        Добавить критерий
    </a>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Конкурс</th>
                <th>Наименование</th>
                <th>Максимальный балл</th>
                <th>Действия</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($kriteriy as $kk)
                <tr>
                    <td>{{ $kk->id }}</td>
                    <td>{{ $kk->konkurs->naimenovanie }}</td>
                    <td>{{ $kk->naimenovanie_kriteriya }}</td>
                    <td>{{ $kk->maksimalnyy_ball }}</td>
                    <td>
                        <a class="btn btn-warning" href="{{ url('kriteriy/edit/'.$kk->id) }}">
                            <i class="fa fa-pencil"></i>
                        </a>

                        <a class="btn btn-danger" href="{{ url('kriteriy/destroy/'.$kk->id) }}">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $kriteriy->links() }}
</div>

@endsection