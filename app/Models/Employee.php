<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    protected $table='employees';
    protected $fillable = [
        'employee_name','emp_code','department', 'email', 'phonenumber', 'joiningdate', 'is_deleted'
    ];
    use HasFactory;

}
