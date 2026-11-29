<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
    <style>.is-invalid { color: red; }</style>
</head>
<body>
    <h2>Добавление критерия</h2>
    <form method="post" action="{{ url('kriteriy') }}">
        @csrf

        <label>Наименование</label>
        <input type="text" name="naimenovanie_kriteriya" value="{{ old('naimenovanie_kriteriya') }}"/>
        @error('naimenovanie_kriteriya')
        <div class="is-invalid">{{ $message }}</div>
        @enderror
        <br>

        <label>Максимальный балл</label>
        <input type="text" name="maksimalnyy_ball" value="{{ old('maksimalnyy_ball') }}"/>
        @error('maksimalnyy_ball')
        <div class="is-invalid">{{ $message }}</div>
        @enderror
        <br>

        <label>Конкурс:</label>
        <select name="id_konkursa">
            <option style="display:none"></option>
            @foreach ($konkursy as $konkurs)
                <option value="{{ $konkurs->id }}"
                    @if(old('id_konkursa') == $konkurs->id) selected
                    @endif>{{ $konkurs->naimenovanie }}
                </option>
            @endforeach
        </select>
        @error('id_konkursa')
        <div class="is-invalid">{{ $message }}</div>
        @enderror
        <br>

        <input type="submit">
    </form>
</body>
</html>