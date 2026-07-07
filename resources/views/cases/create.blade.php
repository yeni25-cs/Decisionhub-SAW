@extends('adminlte::page')

@section('title', 'Tambah Kasus')

@section('content_header')
<h1>Tambah Kasus</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('cases.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label>Nama Kasus</label>

                <input type="text"
                       name="nama_kasus"
                       class="form-control"
                       required>
            </div>

            <div class="form-group mt-3">
                <label>Deskripsi</label>

                <textarea
                    name="deskripsi"
                    class="form-control"
                    rows="4"></textarea>
            </div>

            <br>

            <button class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('cases.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@stop