<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KnowledgeDocument extends Model
{
    use HasFactory, HasUuids;

    protected static string $policy = \App\Policies\KnowledgeDocumentPolicy::class;

    protected $fillable = [
        'user_id',
        'title',
        'file_path',
        'file_type',
        'status',
    ];

    /**
     * Ensure file_path is always relative (strip absolute path if present)
     */
    public function getFilePathAttribute($value): string
    {
        // If the path is absolute, strip the storage path prefix
        $storagePath = storage_path('app/public/');
        
        if (str_starts_with($value, $storagePath)) {
            return str_replace($storagePath, '', $value);
        }
        
        // Also handle /var/www/html/storage/app/public/ format (Docker)
        $dockerPath = '/var/www/html/storage/app/public/';
        if (str_starts_with($value, $dockerPath)) {
            return str_replace($dockerPath, '', $value);
        }
        
        return $value;
    }

    /**
     * Normalize file_path before saving to database
     */
    public function setFilePathAttribute($value): void
    {
        // Strip absolute path prefix if present
        $storagePath = storage_path('app/public/');
        
        if (str_starts_with($value, $storagePath)) {
            $value = str_replace($storagePath, '', $value);
        }
        
        // Also handle /var/www/html/storage/app/public/ format (Docker)
        $dockerPath = '/var/www/html/storage/app/public/';
        if (str_starts_with($value, $dockerPath)) {
            $value = str_replace($dockerPath, '', $value);
        }
        
        $this->attributes['file_path'] = $value;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function chunks(): HasMany
    {
        return $this->hasMany(DocumentChunk::class);
    }
}
