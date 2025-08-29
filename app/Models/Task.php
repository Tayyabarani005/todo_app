<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // The table name (optional if table name = tasks)
    protected $table = 'tasks';

    // Which fields can be mass-assigned
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'last_date',
        'status',
    ];
}
