<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MembershipPayment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'membership_payments';

    protected $fillable = [
        'user_id',
        'amount',
        'payment_method',
        'transaction_id',
        'payment_proof',
        'payment_date',
        'status',
        'remarks',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'payment_date' => 'date',
            'amount'       => 'decimal:2',
            'verified_at'  => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
