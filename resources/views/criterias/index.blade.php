@extends('adminlte::page')

@section('title','Data Kriteria')

@section('content_header')
<h1>Data Kriteria</h1>
@stop

@section('content')

<a href="{{ route('criterias.create') }}"
class="btn btn-primary mb-3">
Tambah Kriteria
</a>

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>
<th>Kasus</th>
<th>Kode</th>
<th>Nama</th>
<th>Atribut</th>
<th>Bobot</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

@forelse($criterias as $criteria)

<tr>

<td>{{ $loop->iteration }}</td>

<td>
    {{ $criteria->decisionCase->nama_kasus ?? '-' }}
</td>

<td>{{ $criteria->kode }}</td>

<td>{{ $criteria->nama }}</td>

<td>{{ ucfirst($criteria->atribut) }}</td>

<td>{{ $criteria->bobot }}</td>

<td>

<a href="{{ route('criterias.edit',$criteria->id) }}"
class="btn btn-warning btn-sm">
Edit
</a>

<form
action="{{ route('criterias.destroy',$criteria->id) }}"
method="POST"
style="display:inline">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin?')">

Hapus

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="7" class="text-center">

Belum ada data

</td>

</tr>

@endforelse

</tbody>

</table>

@stop