@extends('adminlte::page')

@section('title','Tambah Alternatif')

@section('content_header')
<h1>Tambah Alternatif</h1>
@stop

@section('content')

<div class="card">

<div class="card-body">

<form action="{{ route('alternatives.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Kasus</label>

<select name="decision_case_id" class="form-control">

@foreach($cases as $case)

<option value="{{ $case->id }}">
{{ $case->nama_kasus }}
</option>

@endforeach

</select>

</div>

<div class="mb-3">
<label>Kode</label>

<input
type="text"
name="kode"
class="form-control"
placeholder="A1"
required>

</div>

<div class="mb-3">

<label>Nama Alternatif</label>

<input
type="text"
name="nama"
class="form-control"
required>

</div>

<button class="btn btn-success">

Simpan

</button>

<a href="{{ route('alternatives.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

@stop