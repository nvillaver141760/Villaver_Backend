<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'units',
        'semester',
        'term',
        'program_id',
        'prerequisites',
        'description',
    ];

    protected $casts = [
        'units'         => 'integer',
        'prerequisites' => 'array',
    ];

    /**
     * Program this subject belongs to
     */
    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Get prerequisite subject details
     */
    public function getPrerequisiteDetailsAttribute()
    {
        if (empty($this->prerequisites)) return [];

        return Subject::whereIn('id', $this->prerequisites)
            ->select('id', 'code', 'title')
            ->get();
    }
}
