@extends('adminlte::page')

@section('title', 'Data Kasus')

@section('content_header')
<h1>Data Kasus</h1>
@stop

@section('content')

<a href="{{ route('cases.create') }}" class="btn btn-primary mb-3">
    Tambah Kasus
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kasus</th>
            <th>Deskripsi</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>

    <tbody>

    @forelse($cases as $case)

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $case->nama_kasus }}</td>
            <td>{{ $case->deskripsi }}</td>

            <td>
                <a href="{{ route('cases.edit',$case->id) }}"
                    class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('cases.destroy',$case->id) }}"
                    method="POST"
                    style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="4" class="text-center">
                Belum ada data
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

@stop