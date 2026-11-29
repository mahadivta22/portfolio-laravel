<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificatePublicController extends Controller
{
    /**
     * Display a listing of published certificates on the public site.
     */
    public function index(Request $request): View
    {
        $query = Certificate::published();

        // Optional search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('issuer', 'like', "%{$search}%");
            });
        }

        // Optional filter by issuer
        if ($issuer = $request->input('issuer')) {
            $query->where('issuer', $issuer);
        }

        $certificates = $query->ordered()->paginate(12)->withQueryString();
        $issuers = Certificate::published()->distinct()->pluck('issuer')->filter()->values();

        return view('certificates.index', compact('certificates', 'issuers'));
    }

    /**
     * Display a single certificate detail page.
     */
    public function show(Certificate $certificate): View
    {
        if (! $certificate->isPublished()) {
            abort(404, 'Certificate not found or not published yet.');
        }

        $relatedCertificates = Certificate::published()
            ->where('id', '!=', $certificate->id)
            ->where('issuer', $certificate->issuer)
            ->ordered()
            ->take(3)
            ->get();

        return view('certificates.show', compact('certificate', 'relatedCertificates'));
    }
}
