<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
    <style>.is-invalid { color: red; }</style>
</head>
<body>
    <h2>Редактирование критерия</h2>
    <form method="post" action="{{ url('kriteriy/update/'.$kriteriy->id) }}">
        @csrf

        <label>Наименование</label>
        <input type="text" name="naimenovanie_kriteriya" value="@if (old('naimenovanie_kriteriya')) {{old('naimenovanie_kriteriya')}} 
        @else {{$kriteriy->naimenovanie_kriteriya}} @endif"/>
        @error('naimenovanie_kriteriya')
        <div class="is-invalid">{{ $message }}</div>
        @enderror
        <br>

        <label>Максимальный балл</label>
        <input type="text" name="maksimalnyy_ball" value="@if (old('maksimalnyy_ball')) {{old('maksimalnyy_ball')}} 
        @else {{$kriteriy->maksimalnyy_ball}} @endif"/>
        @error('maksimalnyy_ball')
        <div class="is-invalid">{{ $message }}</div>
        @enderror
        <br>

        <label>Конкурс:</label>
        <select name="id_konkursa">
            <option style="display:none"></option>
            @foreach ($konkursy as $konkurs)
                <option value="{{ $konkurs->id }}"
                    @if(old('id_konkursa'))
                        @if(old('id_konkursa') == $konkurs->id) selected @endif
                    @else
                        @if($kriteriy->id_konkursa == $konkurs->id) selected @endif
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