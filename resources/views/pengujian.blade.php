@extends('layouts.app')

@section('content')

<h2 class="text-xl font-bold mb-4">Data Pengujian OCR</h2>

<table class="w-full text-sm">
<tr>
    <th>No</th>
    <th>Gambar</th>
    <th>Akurasi</th>
</tr>

@foreach($data as $i => $d)
<tr>
    <td>{{ $i+1 }}</td>
    <td><img src="{{ asset('storage/'.$d->nama_file) }}" width="80"></td>
    <td>{{ $d->akurasi }}%</td>
</tr>
@endforeach

</table>

@endsection