<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskImport extends Model
{
    protected $fillable = [
        'status',
        'total_rows',
        'processed_rows',
        'failed_rows',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
