<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Proposal extends Model
{
    use HasFactory, HasUuids;

    protected static string $policy = \App\Policies\ProposalPolicy::class;

    protected $fillable = [
        'rfp_id',
        'user_id',
        'title',
        'content',
    ];

    public function rfp(): BelongsTo
    {
    return $this->belongsTo(Rfp::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
