<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadSource extends Model
{
    protected $table = 'lists';
    protected $fillable = [
        'list_name','is_deleted', 'created_at', 'updated_at'
    ];
    use HasFactory, SoftDeletes;
    public function leads()
    {
        return $this->hasMany(Lead::class,'listId');
    }
}
