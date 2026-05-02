@extends('layouts.app')

@section('content')

<h2>Riwayat OCR</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>File</th>
        <th>Hasil OCR</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $d->id }}</td>
        <td>
            <img src="{{ asset('storage/'.$d->nama_file) }}" width="100">
        </td>
        <td style="white-space: pre-line">{{ $d->hasil_ocr }}</td>
    </tr>
    @endforeach

</table>

@endsection