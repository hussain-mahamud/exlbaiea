<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'phone',
        'date_of_birth',
        'address',
        'city',
        'country',
        'profession',
        'membership_type',
        'bird_animal_interest',
        'experience',
        'notes',
        'profile_image',
        'identity_document',
        'membership_number',
        'membership_date',
        'expiry_date',
        'additional_fields',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth'     => 'date',
            'membership_date'   => 'date',
            'expiry_date'       => 'date',
            'additional_fields' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
