<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactAddress extends Model
{
    protected $fillable = [
        'footer_config_id',
        'street',
        'city',
        'post_code',
        'phone',
        'nip',
        'bank_account_number',
        'bank_name',
        'additional_bank_title',
        'additional_bank_number',
        'additional_bank_name',
        'additional_bank_is_active',
        'social',
    ];

    protected function casts(): array
    {
        return [
            'social' => 'boolean',
            'additional_bank_is_active' => 'boolean',
        ];
    }

    public function footerConfig(): BelongsTo
    {
        return $this->belongsTo(FooterConfig::class);
    }
}
