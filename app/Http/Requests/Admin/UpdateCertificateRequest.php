<?php

namespace App\Http\Requests\Admin;

use App\Models\Certificate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateCertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->slug ? Str::slug($this->slug) : Str::slug($this->title);

        $this->merge([
            'slug' => $slug,
            'sort_order' => $this->filled('sort_order') ? (int) $this->sort_order : 0,
        ]);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $certParam = $this->route('certificate');
        $certId = $certParam instanceof Certificate ? $certParam->id : $certParam;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('certificates', 'slug')->ignore($certId)],
            'issuer' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'issue_date' => ['nullable', 'date'],
            'credential_id' => ['nullable', 'string', 'max:255'],
            'credential_url' => ['nullable', 'url', 'max:500'],
            'certificate_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'certificate_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'status' => ['required', 'in:draft,published'],
            'sort_order' => ['integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'certificate_image' => 'certificate image',
            'certificate_file' => 'certificate PDF',
            'credential_url' => 'credential URL',
            'issue_date' => 'issue date',
        ];
    }
}
