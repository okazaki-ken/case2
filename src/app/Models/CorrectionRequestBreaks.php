<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CorrectionRequestBreaks extends Model
{
    use HasFactory;

    protected $fillable=[
        'correction_request_id',
        'break_start',
        'break_end',
    ];


    public function correctionRequest() {
        return $this->belongsTo(CorrectionRequest::class);
    }

    public function getBreakStartAttribute($value){
        if (!$value) return null;
        return Carbon::parse($value)->format('H:i');
    }

    public function getBreakEndAttribute($value){
        if (!$value) return null;
        return Carbon::parse($value)->format('H:i');
    }
}
