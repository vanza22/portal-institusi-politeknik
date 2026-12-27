<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partner extends Model
{
    protected $fillable = [
        'company_name',
        'slug',
        'logo',
        'description',
        'address',
        'industry',
        'website',
        'partnership_status',
    ];

    public function internships(): HasMany
    {
        return $this->hasMany(Internship::class);
    }
}