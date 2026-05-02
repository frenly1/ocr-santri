@extends('layouts.app')

@section('content')

<div class="p-6 space-y-6">

    <!-- HEADER -->
    <div>
        <h2 class="text-2xl font-bold">Tambah Data Santri</h2>
        <p class="text-gray-400 text-sm">
            Input manual & scan OCR + analisis akurasi (skripsi)
        </p>
    </div>

    <!-- ERROR GLOBAL -->
    @if($errors->any())
        <div class="bg-red-500 p-3 rounded text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- SUCCESS -->
    @if(session('success'))
        <div class="bg-green-500 p-3 rounded text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-6">

        <!-- ================= FORM MANUAL ================= -->
        <div class="bg-gray-900 p-6 rounded-xl border border-gray-800 space-y-4">

            <h3 class="font-semibold text-lg">📄 Input Manual</h3>

            <form action="{{ route('santri.store') }}" method="POST">
                @csrf

                <input type="text" name="nama"
                    value="{{ $nama ?? '' }}"
                    placeholder="Nama Lengkap"
                    class="w-full p-3 bg-gray-800 rounded mb-3">

                <input type="text" name="niup"
                    value="{{ $niup ?? '' }}"
                    placeholder="NIUP"
                    class="w-full p-3 bg-gray-800 rounded mb-3">

                <input type="text" name="tempat_lahir"
                    placeholder="Tempat Lahir"
                    class="w-full p-3 bg-gray-800 rounded mb-3">

                <input type="date" name="tanggal_lahir"
                    class="w-full p-3 bg-gray-800 rounded mb-3">

                <textarea name="alamat"
                    placeholder="Alamat"
                    class="w-full p-3 bg-gray-800 rounded mb-3"></textarea>

                <button class="w-full bg-indigo-600 hover:bg-indigo-700 p-3 rounded">
                    💾 Simpan Data
                </button>

            </form>

        </div>

        <!-- ================= OCR ================= -->
        <div class="bg-gray-900 p-6 rounded-xl border border-gray-800 space-y-4">

            <h3 class="font-semibold text-lg">🔍 Scan OCR + Akurasi</h3>

            <form action="{{ route('santri.ocr') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="ocrForm"
                  class="space-y-3">

                @csrf

                <!-- FILE -->
                <input type="file" name="image"
                       accept=".jpg,.jpeg,.png"
                       required
                       class="w-full p-2 bg-gray-800 rounded">

                <!-- ERROR FILE -->
                @error('image')
                    <p class="text-red-400 text-xs">{{ $message }}</p>
                @enderror

                <!-- PREVIEW -->
                <img id="preview" class="hidden w-full rounded shadow">

                <!-- DATA PEMBANDING -->
                <input type="text" name="nama_manual"
                    placeholder="Nama Asli (untuk akurasi)"
                    class="w-full p-3 bg-gray-800 rounded">

                <input type="text" name="niup_manual"
                    placeholder="NIUP Asli (untuk akurasi)"
                    class="w-full p-3 bg-gray-800 rounded">

                <!-- BUTTON -->
                <button type="submit" id="btnOCR"
                    class="w-full bg-yellow-500 hover:bg-yellow-600 p-3 rounded font-semibold">
                    🚀 Scan OCR
                </button>

            </form>

            <!-- LOADING -->
            <div id="loading" class="hidden text-center mt-4">
                <div class="animate-spin border-4 border-indigo-500 border-t-transparent w-10 h-10 rounded-full mx-auto"></div>
                <p class="text-sm mt-2 text-gray-400">Memproses OCR...</p>
            </div>

            <!-- HASIL OCR -->
            @if(isset($ocr_text))
            <div class="bg-black text-green-400 p-3 rounded h-40 overflow-auto text-sm">
                {{ $ocr_text }}
            </div>
            @endif

            <!-- AKURASI -->
            @if(isset($akurasi))
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-4 rounded text-center">
                <p class="text-sm">🎯 Akurasi OCR</p>
                <h1 class="text-3xl font-bold">{{ $akurasi }}%</h1>
            </div>
            @endif

            <!-- INFO -->
            <div class="text-xs text-gray-400 leading-relaxed">
                Sistem OCR mengekstraksi data otomatis dari gambar.
                Akurasi dihitung menggunakan metode string similarity antara
                hasil OCR dan data referensi (nama & NIUP).
            </div>

        </div>

    </div>

</div>

<!-- ================= SCRIPT FINAL ================= -->
<script>

const form = document.getElementById('ocrForm');
const btn = document.getElementById('btnOCR');
const loading = document.getElementById('loading');

// SUBMIT
form.addEventListener('submit', function(){
    loading.classList.remove('hidden');
    btn.innerText = 'Processing...';
    btn.disabled = true;
});

// PREVIEW + VALIDASI
document.querySelector('input[name="image"]').addEventListener('change', function(e){
    const file = e.target.files[0];

    if(file){
        const allowed = ['image/jpeg','image/png','image/jpg'];

        if(!allowed.includes(file.type)){
            alert('❌ Hanya boleh file JPG / PNG');
            e.target.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e){
            const img = document.getElementById('preview');
            img.src = e.target.result;
            img.classList.remove('hidden'); 
        }
        reader.readAsDataURL(file);
    }
});

</script>

@endsection