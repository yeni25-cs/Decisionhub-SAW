@extends('adminlte::page')

@section('title','Edit Alternatif')

@section('content_header')
<h1>Edit Alternatif</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('alternatives.update', $alternative->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
    <label>Kasus</label>

    <select name="decision_case_id" class="form-control" required>

        @foreach($cases as $case)

            <option value="{{ $case->id }}"
                {{ $alternative->decision_case_id == $case->id ? 'selected' : '' }}>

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
           value="{{ $alternative->kode }}"
           required>
</div>

            <div class="mb-3">
                <label>Nama Alternatif</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       value="{{ $alternative->nama }}"
                       required>
            </div>

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('alternatives.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop