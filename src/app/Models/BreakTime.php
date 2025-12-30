<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BreakTime extends Model
{
    use HasFactory;

    protected $table = 'breaks';

    protected $guarded = array('id');

    public function attendance() {
        return $this->belongsTo(Attendance::class);
    }

    public function getBreakStartAttribute($value){
        if ($value === null) return null;
        return Carbon::parse($value)->format('H:i');
    }

    public function getBreakEndAttribute($value){
        if ($value === null) return null;
        return Carbon::parse($value)->format('H:i');
    }

     //  この休憩1回分の時間（分）
    public function getDurationAttribute()
    {
        if (!$this->break_start || !$this->break_end) {
            return 0;
        }
        return Carbon::parse($this->break_end)->diffInMinutes(Carbon::parse($this->break_start));
    }

}
