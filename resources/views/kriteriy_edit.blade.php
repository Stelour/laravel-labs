@extends('layout')
@section('content')

<div class="container-fluid px-5 mt-3">
    <div class="col-3">
        <h2>Редактирование критерия</h2>

        <form method="post" action="{{ url('kriteriy/update/'.$kriteriy->id) }}">
            @csrf

            <div class="mb-3">
                <label for="naimenovanie_kriteriya" class="form-label">Наименование</label>
                <input type="text" class="form-control @error('naimenovanie_kriteriya') is-invalid @enderror"
                       id="naimenovanie_kriteriya" name="naimenovanie_kriteriya"
                       aria-describedby="nameHelp"
                       value="@if(old('naimenovanie_kriteriya')){{ old('naimenovanie_kriteriya') }}@else{{ $kriteriy->naimenovanie_kriteriya }}@endif">

                <div id="nameHelp" class="form-text">Введите наименование критерия (макс. 255 символов)</div>

                @error('naimenovanie_kriteriya')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="maksimalnyy_ball" class="form-label">Максимальный балл</label>
                <input type="text" class="form-control @error('maksimalnyy_ball') is-invalid @enderror"
                       id="maksimalnyy_ball" name="maksimalnyy_ball"
                       aria-describedby="ballHelp"
                       value="@if(old('maksimalnyy_ball')){{ old('maksimalnyy_ball') }}@else{{ $kriteriy->maksimalnyy_ball }}@endif">

                <div id="ballHelp" class="form-text">Введите максимальный балл (целое число)</div>

                @error('maksimalnyy_ball')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="id_konkursa" class="form-label">Конкурс</label>
                <select class="form-select @error('id_konkursa') is-invalid @enderror"
                        id="id_konkursa" name="id_konkursa" aria-describedby="konkursHelp">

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

                <div id="konkursHelp" class="form-text">Выберите конкурс</div>

                @error('id_konkursa')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    </div>
</div>

@endsection