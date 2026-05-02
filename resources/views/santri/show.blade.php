@extends('layouts.app')

@section('content')

<h3>Detail Santri</h3>

<div class="card p-3 mb-3">
    <p><b>Nama:</b> {{ $santri->nama }}</p>
    <p><b>NIUP:</b> {{ $santri->niup }}</p>
    <p><b>Alamat:</b> {{ $santri->alamat }}</p>
</div>

<h4>Riwayat OCR</h4>

<table class="table table-bordered bg-white">
    <tr>
        <th width="120">File</th>
        <th>Hasil OCR</th>
        <th width="160">Tanggal</th>
    </tr>

    @forelse($berkas as $b)
    <tr>
        <td>
            <img src="{{ asset('storage/' . $b->nama_file) }}" width="100">
        </td>
        <td>
            <pre style="max-height:150px; overflow:auto;">{{ $b->hasil_ocr }}</pre>
        </td>
        <td>{{ $b->tanggal_upload }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="3" class="text-center">Belum ada berkas</td>
    </tr>
    @endforelse

</table>

@endsection