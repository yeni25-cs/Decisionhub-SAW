<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Laporan SAW</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
        }

        h2,h3{
            text-align:center;
            margin:0;
        }

        hr{
            margin:15px 0;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-bottom:15px;
        }

        table,th,td{
            border:1px solid #000;
        }

        th,td{
            padding:6px;
        }

        th{
            background:#eaeaea;
        }

    </style>

</head>

<body>

<h2>DECISIONHUB</h2>

<h3>Laporan Hasil Perhitungan Metode SAW</h3>

<hr>

<table>

<tr>
    <td width="30%">Nama Kasus</td>
    <td>{{ $case->nama_kasus }}</td>
</tr>

<tr>
    <td>Deskripsi</td>
    <td>{{ $case->deskripsi }}</td>
</tr>

<tr>
    <td>Tanggal Cetak</td>
    <td>{{ date('d-m-Y') }}</td>
</tr>

</table>

<h3>Hasil Ranking</h3>

<table>

<thead>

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

<p>

<b>Kesimpulan :</b>

Alternatif terbaik berdasarkan metode
<b>Simple Additive Weighting (SAW)</b>
adalah

<b>{{ $hasil[0]['nama'] }}</b>

dengan nilai

<b>{{ number_format($hasil[0]['nilai'],4) }}</b>.

</p>

</body>

</html>