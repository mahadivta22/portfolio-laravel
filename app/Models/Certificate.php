<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Certificate extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'issuer',
        'description',
        'issue_date',
        'credential_id',
        'credential_url',
        'certificate_image',
        'certificate_file',
        'status',
        'sort_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'issue_date' => 'date',
        'sort_order' => 'integer',
    ];

    /**
     * Scope: only published certificates.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope: order by sort_order then newest issue_date.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('issue_date', 'desc');
    }

    /**
     * Check if certificate is published.
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * Get public URL for the certificate image.
     */
    public function getCertificateImageUrlAttribute(): ?string
    {
        if (! $this->certificate_image) {
            return null;
        }

        if (str_starts_with($this->certificate_image, 'http')) {
            return $this->certificate_image;
        }

        return Storage::disk('public')->url($this->certificate_image);
    }

    /**
     * Get public URL for the certificate PDF file.
     */
    public function getCertificateFileUrlAttribute(): ?string
    {
        if (! $this->certificate_file) {
            return null;
        }

        if (str_starts_with($this->certificate_file, 'http')) {
            return $this->certificate_file;
        }

        return Storage::disk('public')->url($this->certificate_file);
    }

    /**
     * Get formatted issue date.
     */
    public function getFormattedIssueDateAttribute(): string
    {
        if (! $this->issue_date) {
            return '—';
        }

        return $this->issue_date->format('F Y');
    }
}
