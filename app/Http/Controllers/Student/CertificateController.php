<?php

namespace App\Http\Controllers\Student;

use App\Domains\Course\Models\Certificate;
use App\Domains\Course\Services\CertificateService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CertificateController extends Controller
{
    public function __construct(
        private CertificateService $certificateService
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $certificates = $this->certificateService->getUserCertificates($user);

        return view('student.certificates.index', compact('certificates'));
    }

    public function show(Certificate $certificate): View
    {
        $this->authorize('view', $certificate);

        $certificate->load(['course', 'user']);

        return view('student.certificates.show', compact('certificate'));
    }

    public function download(Certificate $certificate): BinaryFileResponse
    {
        $this->authorize('download', $certificate);

        return $this->certificateService->download($certificate);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        $data = $this->certificateService->getVerificationData($request->code);

        if (!$data) {
            return view('student.certificates.verify-result', [
                'valid' => false,
                'message' => 'Sertifikat tidak ditemukan'
            ]);
        }

        return view('student.certificates.verify-result', [
            'valid' => $data['is_valid'],
            'certificate' => $data
        ]);
    }
}
