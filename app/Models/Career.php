<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Career extends Model
{
    use HasFactory;
    
    protected $table = 'career_listings';

    protected $fillable = [
        'employer_id',
        'title',
        'salary',
        'location',
        'work_arrangement',
        'employment_type',
        'job_description',
        'qualifications',
        'url',
        'featured'
    ];

    public function employer()
    {
        return $this->belongsTo(Employer::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, foreignPivotKey: 'career_listing_id');
    }
}
