<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    protected $table = 'expense_categories';

    protected $fillable = [
        'name',
        'is_active',
    ];

    public function expenseRecords()
    {
        return $this->hasMany(ExpenseRecord::class, 'category_id');
    }
}
