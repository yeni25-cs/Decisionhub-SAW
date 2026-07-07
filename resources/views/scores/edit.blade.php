@extends('adminlte::page')

@section('title','Edit Penilaian')

@section('content_header')
<h1>Edit Penilaian</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">
        <h3>
            Alternatif : {{ $alternative->nama }}
        </h3>
    </div>

    <div class="card-body">

        <form action="{{ route('scores.update',$alternative->id) }}" method="POST">

            @csrf
            @method('PUT')

            @foreach($criterias as $criteria)

                @php
                    $score = \App\Models\Score::where(
                        'alternative_id',$alternative->id
                    )->where(
                        'criteria_id',$criteria->id
                    )->first();
                @endphp

                <div class="mb-3">

                    <label>
                        {{ $criteria->kode }} - {{ $criteria->nama }}
                    </label>

                    <input
                        type="number"
                        name="nilai[{{ $criteria->id }}]"
                        class="form-control"
                        value="{{ $score->nilai ?? '' }}"
                        required>

                </div>

            @endforeach

            <button class="btn btn-success">
                Simpan Penilaian
            </button>

            <a href="{{ route('scores.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop