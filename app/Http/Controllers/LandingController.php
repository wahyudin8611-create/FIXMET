<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Diagnosis;
use App\Models\RepairGuide;
use App\Services\TechnicianMatchingService;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __construct(private TechnicianMatchingService $matching) {}

    /**
     * Home page. Technicians and numbers come from the database so the page
     * only ever shows what the app can really do.
     */
    public function index(): View
    {
        // Only the device types the knowledge base can diagnose today.
        // "svg" points at the matching illustration in the bento component.
        $devices = [
            ['name' => 'AC Split', 'example' => 'Tidak dingin, menetes, bau apek', 'svg' => 0],
            ['name' => 'Laptop', 'example' => 'Panas, mati sendiri, layar bergaris', 'svg' => 1],
            ['name' => 'Mesin Cuci Top Load', 'example' => 'Bocor, tidak berputar', 'svg' => 3],
            ['name' => 'HP Android', 'example' => 'Baterai boros, layar mati', 'svg' => 4],
        ];

        $features = [
            [
                'label' => 'Diagnosis dari foto',
                'title' => 'Kirim foto kerusakannya, sistem bantu membacanya.',
                'body' => 'Foto dianalisis untuk mencari tanda seperti retak, gosong, karat, atau bocor. Hasilnya berupa daftar kemungkinan kerusakan beserta persentase kecocokannya.',
                'note' => 'Hasil adalah kemungkinan berdasarkan foto, belum kepastian teknis.',
                'bg' => 'white',
                'flip' => false,
            ],
            [
                'label' => 'Sistem pakar',
                'title' => 'Setiap hasil bisa dicek alasannya.',
                'body' => 'FIXMATE memakai metode forward chaining: gejala yang kamu jawab dicocokkan dengan aturan diagnosis satu per satu. Tombol "Mengapa?" menunjukkan gejala mana saja yang membuat sistem sampai ke hasil itu.',
                'note' => 'Persentase menunjukkan seberapa cocok gejala dengan aturan, bukan jaminan pasti benar.',
                'bg' => 'gray',
                'flip' => true,
            ],
            [
                'label' => 'Panduan perbaikan',
                'title' => 'Mau perbaiki sendiri? Ikuti panduannya.',
                'body' => 'Setiap diagnosis punya panduan langkah demi langkah dan label risiko dari Rendah sampai Kritis, supaya kamu bisa memutuskan apakah aman dikerjakan sendiri atau sebaiknya memanggil teknisi.',
                'note' => 'Untuk risiko Tinggi dan Kritis, sistem menyarankan memanggil teknisi.',
                'bg' => 'dark',
                'flip' => false,
            ],
        ];

        $verifiedTechnicians = $this->matching->findAll();
        $technicians = $verifiedTechnicians->take(3);

        $stats = [
            ['label' => 'Jenis perangkat', 'value' => Device::count(), 'suffix' => ''],
            ['label' => 'Jenis kerusakan dikenali', 'value' => Diagnosis::count(), 'suffix' => ''],
            ['label' => 'Panduan perbaikan', 'value' => RepairGuide::count(), 'suffix' => ''],
            ['label' => 'Teknisi mitra', 'value' => $verifiedTechnicians->count(), 'suffix' => ''],
        ];

        return view('landing.index', compact('devices', 'features', 'technicians', 'stats'));
    }
}
