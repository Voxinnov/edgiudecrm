<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class University extends Model
{
    protected $table='universities';
    protected $fillable = [
        'university_name','short_name'
    ];
    use HasFactory, SoftDeletes;

    /**
     * Get the courses offered by the university.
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
