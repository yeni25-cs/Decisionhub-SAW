@extends('adminlte::page')

@section('title', 'Data Alternatif')

@section('content_header')
<h1>Data Alternatif</h1>
@stop

@section('content')

<a href="{{ route('alternatives.create') }}"
class="btn btn-primary mb-3">
Tambah Alternatif
</a>

<table class="table table-bordered">

    <thead>
        <tr>
            <th>No</th>
            <th>Kasus</th>
            <th>Kode</th>
            <th>Nama Alternatif</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>

    <tbody>

    @forelse($alternatives as $alternative)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $alternative->decisionCase->nama_kasus ?? '-' }}</td>

            <td>{{ $alternative->kode }}</td>

            <td>{{ $alternative->nama }}</td>

            <td>

                <a href="{{ route('alternatives.edit',$alternative->id) }}"
                class="btn btn-warning btn-sm">
                Edit
                </a>

                <form
                action="{{ route('alternatives.destroy',$alternative->id) }}"
                method="POST"
                style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button
                    onclick="return confirm('Yakin?')"
                    class="btn btn-danger btn-sm">
                    Hapus
                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="5" class="text-center">
                Belum ada data
            </td>

        </tr>

    @endforelse

    </tbody>

</table>

@stop