<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Source extends Model
{
    protected $table='sources';
    protected $fillable = [
        'source_name'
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
