<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable=[
        'user_id',
        'work_date',
        'clock_in',
        'clock_out',
        'is_correction_pending',
        'remarks',
    ];

    public function breaks(){
        return $this->hasMany(BreakTime::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function correctionRequests(){
        return $this->hasMany(CorrectionRequest::class);
    }


    //clock_inのカラムの整形
     public function getClockInAttribute($value){
        if ($value) {            
            return Carbon::parse($value)->format('H:i');
        }
        return null;
    }
    //clock_outのカラムの整形
    public function getClockOutAttribute($value){
        if ($value) {
            return Carbon::parse($value)->format('H:i');
        }
        return null;
    }

    //今日の勤怠だけ取りだす指示
    public function scopeToday($query){
        return $query->whereDate('work_date', now()->toDateString());
    }

     //合計休憩時間（分）
    public function getTotalBreakTimeAttribute()
    {
        return $this->breaks->sum('duration');
    }

    //合計休憩時間 (hh:mm)
    public function getTotalBreakTimeFormattedAttribute()
    {
        $totalMinutes = $this->total_break_time;
        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        return sprintf('%d:%02d', $hours, $minutes);
    }

    //  勤務時間（hh:mm）
    public function getTotalWorkAttribute()
    {
        if (!$this->clock_in || !$this->clock_out) {
            return 0;
        }

        $totalTime = Carbon::parse($this->clock_out)
            ->diffInMinutes(Carbon::parse($this->clock_in));

        $workTotal = $totalTime - $this->total_break_time;

        $hours = floor($workTotal /60);
        $minutes = $workTotal % 60;

        return sprintf('%d:%02d',$hours,$minutes);
    }

    //work_dateをCarbonにキャスト
    protected $casts = [
        'work_date' => 'date',
    ];
    
}
