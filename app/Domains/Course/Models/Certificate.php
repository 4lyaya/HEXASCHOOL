<?php

namespace App\Domains\Course\Models;

use App\Domains\User\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'enrollment_id',
        'certificate_number',
        'title',
        'file_path',
        'pdf_path',
        'issued_at',
        'expires_at',
        'metadata',
        'is_verified',
        'verification_code',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_verified' => 'boolean',
        'metadata' => 'array',
    ];

    /**
     * Get the user that owns the certificate.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the course that owns the certificate.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the enrollment that owns the certificate.
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * Scope a query to only verified certificates.
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    /**
     * Generate certificate number.
     */
    public static function generateNumber(): string
    {
        $prefix = 'CERT';
        $year = date('Y');
        $month = date('m');
        $random = strtoupper(substr(uniqid(), -6));

        return "{$prefix}-{$year}{$month}-{$random}";
    }

    /**
     * Generate verification code.
     */
    public static function generateVerificationCode(): string
    {
        return strtoupper(bin2hex(random_bytes(8)));
    }

    /**
     * Get certificate URL.
     */
    public function getCertificateUrlAttribute(): ?string
    {
        if ($this->pdf_path) {
            return asset('storage/' . $this->pdf_path);
        }

        return null;
    }

    /**
     * Verify certificate.
     */
    public function verify(): bool
    {
        return $this->update(['is_verified' => true]);
    }

    /**
     * Check if certificate is expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Check if certificate is valid.
     */
    public function isValid(): bool
    {
        return $this->is_verified && !$this->isExpired();
    }
}
