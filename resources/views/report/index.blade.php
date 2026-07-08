@extends('adminlte::page')

@section('title','Laporan Hasil SAW')

@section('content_header')
<h1>Laporan Hasil Perhitungan Metode SAW</h1>
@stop

@section('content')

<div class="mb-3">

    <a href="{{ route('report.pdf') }}"
       class="btn btn-danger">

        <i class="fas fa-file-pdf"></i>

        Download PDF

    </a>

</div>

<div class="card">

    <div class="card-header bg-primary">

        <h3 class="card-title text-white">

            Laporan Perhitungan Metode SAW

        </h3>

    </div>

    <div class="card-body">

        <h4>Informasi Laporan</h4>

        <table class="table table-bordered w-50">

            <tr>

            <tr>

    <th width="200">

        Nama Kasus

    </th>

    <td>

        {{ $case->nama_kasus }}

    </td>

</tr>

<tr>

    <th>

        Deskripsi

    </th>

    <td>

        {{ $case->deskripsi }}

    </td>

</tr>

                <th width="200">Tanggal Cetak</th>

                <td>{{ date('d-m-Y') }}</td>

            </tr>

            <tr>

                <th>Jumlah Alternatif</th>

                <td>{{ $alternatives->count() }}</td>

            </tr>

            <tr>

                <th>Jumlah Kriteria</th>

                <td>{{ $criterias->count() }}</td>

            </tr>

        </table>

        <hr>

        <h4>Data Kriteria</h4>

        <table class="table table-bordered">

            <thead class="table-dark">

            <tr>

                <th>Kode</th>

                <th>Nama</th>

                <th>Bobot</th>

                <th>Atribut</th>

            </tr>

            </thead>

            <tbody>

            @foreach($criterias as $criteria)

            <tr>

                <td>{{ $criteria->kode }}</td>

                <td>{{ $criteria->nama }}</td>

                <td>{{ $criteria->bobot }}</td>

                <td>{{ ucfirst($criteria->atribut) }}</td>

            </tr>

            @endforeach

            </tbody>

        </table>

        <hr>

        <h4>Data Alternatif</h4>

        <table class="table table-bordered">

            <thead class="table-dark">

            <tr>

                <th>Kode</th>

                <th>Nama Alternatif</th>

            </tr>

            </thead>

            <tbody>

            @foreach($alternatives as $alternative)

            <tr>

                <td>{{ $alternative->kode }}</td>

                <td>{{ $alternative->nama }}</td>

            </tr>

            @endforeach

            </tbody>

        </table>

        <hr>

        <h4>Hasil Ranking</h4>

        <table class="table table-bordered">

            <thead class="table-dark">

            <tr>

                <th>Ranking</th>

                <th>Kode</th>

                <th>Alternatif</th>

                <th>Nilai SAW</th>

            </tr>

            </thead>

            <tbody>

            @foreach($hasil as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item['kode'] }}</td>

                <td>{{ $item['nama'] }}</td>

                <td>{{ number_format($item['nilai'],4) }}</td>

            </tr>

            @endforeach

            </tbody>

        </table>

        <hr>

        <h4>Kesimpulan</h4>

        <div class="alert alert-success">

            Berdasarkan hasil perhitungan menggunakan metode
            <strong>Simple Additive Weighting (SAW)</strong>,
            alternatif terbaik adalah

            <strong>{{ $hasil[0]['nama'] }}</strong>

            dengan nilai preferensi

            <strong>{{ number_format($hasil[0]['nilai'],4) }}</strong>.

        </div>

    </div>

</div>

@stop