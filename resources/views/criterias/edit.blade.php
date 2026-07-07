@extends('adminlte::page')

@section('title','Edit Kriteria')

@section('content_header')
<h1>Edit Kriteria</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('criterias.update',$criteria->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

<label>Kasus</label>

<select name="decision_case_id" class="form-control">

@foreach($cases as $case)

<option
value="{{ $case->id }}"
{{ $criteria->decision_case_id==$case->id?'selected':'' }}>

{{ $case->nama_kasus }}

</option>

@endforeach

</select>

</div>

            <div class="mb-3">
                <label>Kode</label>

                <input type="text"
                       name="kode"
                       class="form-control"
                       value="{{ $criteria->kode }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Nama Kriteria</label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       value="{{ $criteria->nama }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Atribut</label>

                <select name="atribut" class="form-control">

                    <option value="benefit"
                        {{ $criteria->atribut=='benefit'?'selected':'' }}>
                        Benefit
                    </option>

                    <option value="cost"
                        {{ $criteria->atribut=='cost'?'selected':'' }}>
                        Cost
                    </option>

                </select>

            </div>

            <div class="mb-3">
                <label>Bobot</label>

                <input type="number"
                       step="0.01"
                       name="bobot"
                       class="form-control"
                       value="{{ $criteria->bobot }}"
                       required>
            </div>

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('criterias.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop