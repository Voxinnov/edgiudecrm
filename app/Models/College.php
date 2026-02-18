<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class College extends Model
{
    use HasFactory, SoftDeletes;
    protected $table='colleges';
    protected $fillable = [
        'college_name','street','city','state','postal_code','country','email','phone'
    ];

    /**
     * Get the courses offered by the college.
     */
    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
    public function customers()
    {
        return $this->hasMany(Customer::class);
    }
}
