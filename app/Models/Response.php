<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Response extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable=['response','activity','created_at','updated_at'];

   public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
