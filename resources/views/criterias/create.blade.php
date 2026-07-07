@extends('adminlte::page')

@section('title','Tambah Kriteria')

@section('content_header')
<h1>Tambah Kriteria</h1>
@stop

@section('content')


<div class="card">
    <div class="card-body">

        <form action="{{ route('criterias.store') }}" method="POST">

            @csrf

            <div class="mb-3">
    <label>Kasus</label>

    <select name="decision_case_id" class="form-control" required>

        <option value="">-- Pilih Kasus --</option>

        @foreach($cases as $case)

            <option value="{{ $case->id }}">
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
                       placeholder="C1"
                       required>
            </div>

            <div class="mb-3">
                <label>Nama Kriteria</label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Atribut</label>

                <select name="atribut" class="form-control">

                    <option value="benefit">
                        Benefit
                    </option>

                    <option value="cost">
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
                       placeholder="0.30"
                       required>
            </div>

            <button class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('criterias.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop