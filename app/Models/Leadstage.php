<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Leadstage extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable=['lead_stage','created_at','updated_at'];

    public function leads()
    {
        return $this->hasMany(Lead::class, 'leadstage_id');
    }
}
