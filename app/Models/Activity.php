<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class activity extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable=['activity_name','created_at','updated_at'];

    public function responses()
    {
        return $this->hasMany(Response::class,'activity');
    }
    public function leads()
    {
        return $this->hasMany(Lead::class,'activity_id');
    }
    public function fields()
    {
        return $this->hasMany(ActivityField::class);
    }
    public function templates()
    {
        return $this->hasMany(Template::class, 'activity_id'); // or 'template_type' if that's the column name
    }
}
