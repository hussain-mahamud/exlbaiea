<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IncomeRecord extends Model
{
    use SoftDeletes;

    protected $table = 'income_records';

    protected $fillable = [
        'category_id',
        'amount',
        'date',
        'description',
        'attachment',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date'   => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function category()
    {
        return $this->belongsTo(IncomeCategory::class, 'category_id');
    }
}
