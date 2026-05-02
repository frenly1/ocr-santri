<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Santri;
use App\Models\Berkas;
use thiagoalessio\TesseractOCR\TesseractOCR;

class SantriController extends Controller
{
    // =============================
    // INDEX
    // =============================
    public function index()
    {
        $santri = Santri::latest()->get();
        return view('santri.index', compact('santri'));
    }

    // =============================
    // CREATE
    // =============================
    public function create()
    {
        return view('santri.create');
    }

    // =============================
    // STORE MANUAL
    // =============================
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'niup' => 'required'
        ]);

        Santri::create($request->all());

        return redirect('/santri')
            ->with('success', 'Data berhasil disimpan');
    }

    // =============================
    // 🔥 SIMILARITY FUNCTION
    // =============================
    private function similarity($text1, $text2)
    {
        if (!$text1 || !$text2) return 0;

        similar_text(strtolower($text1), strtolower($text2), $percent);
        return $percent;
    }

    // =============================
    // 🔥 HITUNG AKURASI (REAL)
    // =============================
    private function hitungAkurasiLengkap($dataAsli, $dataOCR)
    {
        $fields = ['nama','niup'];

        $total = 0;
        $count = 0;

        foreach ($fields as $field) {

            if (!empty($dataAsli[$field]) && !empty($dataOCR[$field])) {

                $percent = $this->similarity(
                    $dataAsli[$field],
                    $dataOCR[$field]
                );

                $total += $percent;
                $count++;
            }
        }

        if ($count == 0) return 0;

        return round($total / $count, 2);
    }

    // =============================
    // 🔥 PARSING OCR (SMART)
    // =============================
    private function parsingOCR($text)
    {
        $lines = explode("\n", $text);

        $nama = '';
        $niup = '';

        foreach ($lines as $line) {

            $clean = trim($line);

            // cari nama (lebih fleksibel)
            if ($nama == '' && stripos($clean, 'nama') !== false) {
                $nama = preg_replace('/[^A-Za-z\s]/', '', $clean);
            }

            // cari angka panjang (NIUP)
            if ($niup == '' && preg_match('/\d{4,}/', $clean)) {
                preg_match('/\d{4,}/', $clean, $match);
                $niup = $match[0];
            }
        }

        return [
            'nama' => $nama,
            'niup' => $niup
        ];
    }

    // =============================
    // 🔥 OCR FINAL (SKRIPSI READY)
    // =============================
    public function ocr(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        try {

            // =============================
            // UPLOAD FILE
            // =============================
            $file = $request->file('image');
            $path = $file->store('uploads', 'public');
            $fullPath = storage_path('app/public/' . $path);

            // =============================
            // OCR PROCESS
            // =============================
            $text = (new TesseractOCR($fullPath))
                ->executable('C:\\Program Files\\Tesseract-OCR\\tesseract.exe')
                ->lang('eng')
                ->run();

            // =============================
            // PARSING OCR
            // =============================
            $hasilOCR = $this->parsingOCR($text);

            // =============================
            // DATA ASLI (UNTUK AKURASI)
            // =============================
            $dataAsli = [
                'nama' => $request->input('nama_manual'),
                'niup' => $request->input('niup_manual')
            ];

            // =============================
            // HITUNG AKURASI
            // =============================
            $akurasi = $this->hitungAkurasiLengkap($dataAsli, $hasilOCR);

            // =============================
            // SIMPAN KE DATABASE
            // =============================
            Berkas::create([
                'santri_id' => null,
                'nama_file' => $path,
                'hasil_ocr' => $text,
                'akurasi' => $akurasi
            ]);

            // =============================
            // RETURN KE VIEW
            // =============================
            return view('santri.create', [
                'nama' => $hasilOCR['nama'],
                'niup' => $hasilOCR['niup'],
                'ocr_text' => $text,
                'akurasi' => $akurasi
            ]);

        } catch (\Exception $e) {
            return back()->with('error', 'OCR gagal: ' . $e->getMessage());
        }
    }

    // =============================
    // DELETE
    // =============================
    public function destroy($id)
    {
        Santri::destroy($id);

        return redirect('/santri')
            ->with('success', 'Data berhasil dihapus');
    }
}