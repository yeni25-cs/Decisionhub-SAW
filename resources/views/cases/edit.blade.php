@extends('adminlte::page')

@section('title', 'Edit Kasus')

@section('content_header')
<h1>Edit Kasus</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('cases.update',$case->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Kasus</label>

                <input
                    type="text"
                    name="nama_kasus"
                    class="form-control"
                    value="{{ $case->nama_kasus }}"
                    required>
            </div>

            <div class="form-group mt-3">
                <label>Deskripsi</label>

                <textarea
                    name="deskripsi"
                    class="form-control"
                    rows="4">{{ $case->deskripsi }}</textarea>
            </div>

            <br>

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('cases.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop