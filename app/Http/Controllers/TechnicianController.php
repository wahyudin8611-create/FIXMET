<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Technician;
use App\Services\CostEstimationService;
use App\Services\TechnicianMatchingService;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    public function __construct(
        private TechnicianMatchingService $matching,
        private CostEstimationService $estimation,
    ) {}

    public function index(Request $request)
    {
        $area = $request->string('area')->trim()->toString() ?: null;
        $specialization = $request->string('specialization')->trim()->toString() ?: null;

        $consultation = $this->consultationInContext($request);

        $technicians = ($consultation && $consultation->diagnosis && $specialization === null)
            ? $this->matching->findForDiagnosis($consultation->diagnosis, $area)
            : $this->matching->findAll($area, $specialization);

        // Bila dibuka dari hasil diagnosis, hitung estimasi biaya dinamis
        // per teknisi berdasarkan analisis kerusakan AI.
        $estimate = null;
        $perTechnician = [];

        if ($consultation) {
            $estimate = $this->estimation->for($consultation);
            foreach ($technicians as $technician) {
                $perTechnician[$technician->id] = $this->estimation->perTechnician($estimate, $technician);
            }
        }

        return view('technicians.index', compact(
            'technicians',
            'estimate',
            'perTechnician',
            'consultation',
            'area',
            'specialization',
        ));
    }

    public function show(Request $request, Technician $technician)
    {
        abort_unless($technician->status === 'verified' && $technician->is_verified, 404);

        $technician->load('user', 'reviews.user');
        $consultation = $this->consultationInContext($request);
        $technicianEstimate = $consultation
            ? $this->estimation->perTechnician($this->estimation->for($consultation), $technician)
            : null;

        return view('technicians.show', compact('technician', 'consultation', 'technicianEstimate'));
    }

    /**
     * Konsultasi yang boleh dilihat penampil saat ini (mengikuti aturan
     * ConsultationPolicy: tamu lewat token/link, pemilik, atau admin).
     * Dicari lewat access_token, bukan id berurutan, agar diagnosis tamu
     * lain tidak bisa ditebak.
     */
    private function consultationInContext(Request $request): ?Consultation
    {
        if (! $request->filled('consultation')) {
            return null;
        }

        $consultation = Consultation::with('device.category', 'diagnosis')
            ->where('access_token', $request->string('consultation'))
            ->first();

        if (! $consultation || $consultation->status === 'in_progress') {
            return null;
        }

        if ($consultation->isGuest()) {
            return $consultation;
        }

        $user = $request->user();

        return $user && ($user->id === $consultation->user_id || $user->isAdmin())
            ? $consultation
            : null;
    }
}
