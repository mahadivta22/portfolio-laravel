<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCertificateRequest;
use App\Http\Requests\Admin\UpdateCertificateRequest;
use App\Models\Certificate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CertificateController extends Controller
{
    /**
     * Display a listing of certificates in the admin panel.
     */
    public function index(Request $request): View
    {
        $query = Certificate::query();

        // Full-text search by title, issuer, or credential_id
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('issuer', 'like', "%{$search}%")
                    ->orWhere('credential_id', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($status = $request->input('status')) {
            if (in_array($status, ['published', 'draft'])) {
                $query->where('status', $status);
            }
        }

        // Filter by issuer
        if ($issuer = $request->input('issuer')) {
            $query->where('issuer', $issuer);
        }

        $certificates = $query
            ->orderBy('sort_order', 'asc')
            ->orderBy('issue_date', 'desc')
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'all' => Certificate::count(),
            'published' => Certificate::where('status', 'published')->count(),
            'draft' => Certificate::where('status', 'draft')->count(),
        ];

        $issuers = Certificate::distinct()->pluck('issuer')->filter()->values();

        return view('admin.certificates.index', compact('certificates', 'counts', 'issuers'));
    }

    /**
     * Show the form for creating a new certificate.
     */
    public function create(): View
    {
        return view('admin.certificates.create');
    }

    /**
     * Store a newly created certificate in storage.
     */
    public function store(StoreCertificateRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Handle certificate image upload
        if ($request->hasFile('certificate_image')) {
            $validated['certificate_image'] = $request->file('certificate_image')
                ->store('certificates/images', 'public');
        }

        // Handle PDF upload
        if ($request->hasFile('certificate_file')) {
            $validated['certificate_file'] = $request->file('certificate_file')
                ->store('certificates/files', 'public');
        }

        $certificate = Certificate::create($validated);

        return redirect()->route('admin.certificates.index')
            ->with('success', "Certificate '{$certificate->title}' was successfully created!");
    }

    /**
     * Show the form for editing the specified certificate.
     */
    public function edit(Certificate $certificate): View
    {
        return view('admin.certificates.edit', compact('certificate'));
    }

    /**
     * Update the specified certificate in storage.
     */
    public function update(UpdateCertificateRequest $request, Certificate $certificate): RedirectResponse
    {
        $validated = $request->validated();

        // Replace certificate image
        if ($request->hasFile('certificate_image')) {
            if ($certificate->certificate_image && ! str_starts_with($certificate->certificate_image, 'http')) {
                Storage::disk('public')->delete($certificate->certificate_image);
            }
            $validated['certificate_image'] = $request->file('certificate_image')
                ->store('certificates/images', 'public');
        }

        // Replace PDF file
        if ($request->hasFile('certificate_file')) {
            if ($certificate->certificate_file && ! str_starts_with($certificate->certificate_file, 'http')) {
                Storage::disk('public')->delete($certificate->certificate_file);
            }
            $validated['certificate_file'] = $request->file('certificate_file')
                ->store('certificates/files', 'public');
        }

        $certificate->update($validated);

        return redirect()->route('admin.certificates.index')
            ->with('success', "Certificate '{$certificate->title}' was successfully updated!");
    }

    /**
     * Remove the specified certificate from storage.
     */
    public function destroy(Certificate $certificate): RedirectResponse
    {
        $title = $certificate->title;

        // Delete associated image file
        if ($certificate->certificate_image && ! str_starts_with($certificate->certificate_image, 'http')) {
            Storage::disk('public')->delete($certificate->certificate_image);
        }

        // Delete associated PDF file
        if ($certificate->certificate_file && ! str_starts_with($certificate->certificate_file, 'http')) {
            Storage::disk('public')->delete($certificate->certificate_file);
        }

        $certificate->delete();

        return redirect()->route('admin.certificates.index')
            ->with('success', "Certificate '{$title}' was successfully deleted.");
    }
}
