<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    protected $fillable= ['course_name','duration','fees','created_at','updated_at'];
    use HasFactory, SoftDeletes;
    
    public function lead()
    {
        return $this->hasMany(Lead::class);
    }
    public function customers()
    {
        return $this->hasMany(Customer::class);
    }
}
