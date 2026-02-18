<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phonenumber',
        'type',
        'is_deleted',
        'emp_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    public function leads()
    {
        return $this->hasMany(Lead::class,'agentId');
    }
    public function customers()
    {
        return $this->hasMany(Customer::class);
    }
    public function followups()
    {
        return $this->hasMany(FollowUp::class);
    }
    public function convertedLeads()
    {
        // Get leads that are associated with customers
        return $this->leads()->whereHas('customer');
    }

    public function totalLeads()
    {
        return $this->leads()->count();
    }

    public function conversionRate()
    {
        $totalLeads = $this->totalLeads();
        return $totalLeads > 0 ? ($this->convertedLeads()->count() / $totalLeads) * 100 : 0;
    }
    public function agentLogs()
    {
        return $this->hasMany(AgentLog::class, 'agent_id');
    }
}
