<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;
    protected $primaryKey = 'id'; 
    protected $table = 'companies';

    protected $fillable = [
        'company_name', 
        'company_logo', 
        'company_contact_number', 
        'company_email', 
        'country',
        'state',
        'city',
        'pincode',
        'is_deleted',
        'created_at', 
        'updated_at'
    ];
}
