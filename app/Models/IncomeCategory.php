<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomeCategory extends Model
{
    protected $table = 'income_categories';

    protected $fillable = [
        'name',
        'is_active',
    ];

    public function incomeRecords()
    {
        return $this->hasMany(IncomeRecord::class, 'category_id');
    }
}
