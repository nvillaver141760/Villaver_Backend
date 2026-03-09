<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'duration',
        'total_units',
        'status',
        'description',
    ];

    protected $casts = [
        'duration'    => 'integer',
        'total_units' => 'integer',
    ];

    /**
     * Subjects that belong to this program
     */
    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    /**
     * Scope: only active programs
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
