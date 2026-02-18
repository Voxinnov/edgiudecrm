<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'customers';

    protected $fillable = [
        'customer_name','customer_email','customer_phone', 'course_admitted', 'college_admitted', 'university_admitted', 
        'p_address1','p_address2','p_state','p_city','p_country','p_pincode',
        'c_address1','c_address2', 'c_state','c_city','c_country','c_pincode',
        'created_at', 'updated_at','created_by','updated_by','fee_paid'
    ];

    // Relationship with the Course model, including soft-deleted courses
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_admitted')->withTrashed();
    }

    // Relationship with the College model, including soft-deleted colleges
    public function college()
    {
        return $this->belongsTo(College::class, 'college_admitted')->withTrashed();
    }

    // Relationship with the University model, including soft-deleted universities
    public function university()
    {
        return $this->belongsTo(University::class, 'university_admitted')->withTrashed();
    }

    // Relationship with the User model, including soft-deleted users
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }
}
