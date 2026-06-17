<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunityReport extends Model
{
    protected $fillable = ['title', 'category', 'date', 'status', 'created_by'];
}
