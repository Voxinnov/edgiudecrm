<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
   
    protected $table='leads';
    protected $fillable = [
        'reference_number','agentId','listId','activity_id','leadstage_id','lead_name','email','phone','alternate_phone','address1','district','state','country','source','pincode','pin','course_looking_for','course_suggested','scheduled_date','status','university_id','college_id','created_at', 'updated_at','created_by', 'updated_by'
    ];
    use HasFactory, SoftDeletes;

    public function user()
    {
        return $this->belongsTo(User::class,'agentId');
    }
    public function leadSource()
    {
        return $this->belongsTo(LeadSource::class,'listId', 'id');
    }
    public function course()
    {
        return $this->belongsTo(Course::class,'course_suggested');
    }
    public function activity()
    {
        return $this->belongsTo(Activity::class,'activity_id');
    }
    public function leadstage()
    {
        return $this->belongsTo(Leadstage::class,'leadstage_id');
    }
    public function college()
    {
        return $this->belongsTo(College::class,'college_id');
    }
    public function university()
    {
        return $this->belongsTo(University::class,'university_id');
    }
    public function followUps()
    {
        return $this->hasMany(FollowUp::class,'lead_id');
    }
    public function customer()
    {
        return $this->hasOne(Customer::class, 'lead_id');
    }

    public function isConverted()
    {
        return $this->customer()->exists();
    }
    public function isLost()
    {
        return $this->status === 'Closed';
    }
}
