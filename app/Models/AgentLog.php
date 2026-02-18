<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentLog extends Model
{
    use HasFactory;

    protected $fillable = ['agent_id', 'login_at', 'logout_at'];
    protected $casts = [
        'login_at' => 'datetime',
        'logout_at' => 'datetime',
    ];
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}
