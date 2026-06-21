<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Seminar extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'speaker',
        'date',
        'time',
        'venue',
        'images',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date'   => 'date',
            'images' => 'array',
        ];
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'upcoming')
                     ->where('date', '>=', now()->toDateString())
                     ->orderBy('date', 'asc');
    }

    public function scopePublished($query)
    {
        return $query->whereIn('status', ['upcoming', 'ongoing', 'completed']);
    }
}
