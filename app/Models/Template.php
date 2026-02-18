<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasFactory;
    protected $fillable=['name','message','activity_id'];
    
    public function activity()
    {
        return $this->belongsTo(Activity::class, 'activity_id'); // or 'template_type' if you use that name
    }
}
