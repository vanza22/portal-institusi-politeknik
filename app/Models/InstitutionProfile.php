<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionProfile extends Model
{
    protected $fillable = [
        'institution_name',
        'logo',
        'description',
        'address',
        'phone',
        'email',
        'website',
        'vision',
        'mission',
    ];
}