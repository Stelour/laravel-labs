<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
    @extends('layout')
    @section('content')
        <h2>{{ $message }}</h2>
        <a href="{{ url('kriteriy') }}">Назад</a>
    @endsection
</body>
</html>