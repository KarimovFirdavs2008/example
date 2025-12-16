<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projects extends Model
{
    use HasFactory;
    protected $table = 'projects';
    protected $fillable = ['title','description','git_link','image',
        'user_id','tags','stack','demo_url','status_id','category_id'];
    protected $casts = [
        'tags' => 'array',
        'stack' => 'array',
    ];
}
