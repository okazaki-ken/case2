<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CorrectionRequest extends Model
{
    use HasFactory;

    protected $fillable=[
        'attendance_id',
        'user_id',
        'new_clock_in',
        'new_clock_out',
        'status',
        'admin_id',
        'remarks',
    ];

    public function attendance()    {
        return $this->belongsTo(Attendance::class);
    }

    public function breaks(){
        return $this->hasMany(CorrectionRequestBreaks::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function admin()    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function getNewClockInAttribute($value){
        if (!$value) return null;
        return Carbon::parse($value)->format('H:i');
    }

    public function getNewClockOutAttribute($value){
        if (!$value) return null;
        return Carbon::parse($value)->format('H:i');
    }
}
