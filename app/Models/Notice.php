<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'publish_date',
        'attachment',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'publish_date' => 'date',
            'is_active'    => 'boolean',
        ];
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('publish_date', '<=', now()->toDateString())
                     ->orderBy('publish_date', 'desc');
    }
}
