<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'category',
        'course',
        'date',
        'description',
        'full_description',
        'image',
        'researcher',
        'matrix_number',
        'semester',
        'researcher_initials',
        'technologies',
        'status',
        'demo_link',
        'github_link',
        'link',
        'related_research_id',
        'related_research_external',
        'grant_type',
        'grant_number',
        'leader_name',
        'contributors',
        'supervisor',
        'department',
        'reference',
        'staff_id',
    ];

    protected $casts = [
        'technologies' => 'array',
    ];
    public function achievement()
    {
        return $this->hasOne(Achievement::class);
    }
}
