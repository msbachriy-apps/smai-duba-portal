<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedbacks';

    protected $fillable = [
        'sender_name',
        'sender_role',
        'category',
        'message',
        'status',
        'admin_notes',
    ];
}
