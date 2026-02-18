<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class FollowUp extends Model
{
    use HasFactory;

    protected $casts = [
        'conducted_date' => 'datetime:Y-m-d H:i:s',
        'nextschedule_date' => 'date:Y-m-d',
    ];
    protected $fillable = ['lead_id', 'activity_id', 'followup','nextschedule_date','conducted_date','extra_info','notes','response_id', 'leadstage_id','updated_by'];

    public function lead()
    {
        return $this->belongsTo(Lead::class)->withTrashed();
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class)->withTrashed();
    }
    public function response()
    {
        return $this->belongsTo(Response::class)->withTrashed();
    }

    public function leadstage()
    {
        return $this->belongsTo(Leadstage::class)->withTrashed();
    }
    public function user()
    {
        return $this->belongsTo(User::class,'updated_by')->withTrashed();
    }
}
