<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Breaktime;
use App\Models\CorrectionRequest;
use App\Models\CorrectionRequestBreaks;
use Carbon\Carbon;
use App\Http\Requests\CorrectionRequestRequest;

class CorrectionRequestController extends Controller
{
    public function index(Request $request)    {
        $user = auth()->user();
        $status = $request->query('status', 'pending');

        $query = CorrectionRequest::with(['attendance', 'user'])
            ->where('status', $status)
            ->orderBy('created_at', 'desc');

        if (!$user->is_admin) {
            $query->where('user_id', $user->id);
        }

        $lists = $query->get();

        return view('list', compact('lists', 'status'));
    }

    //管理者の勤務更新承認
    public function approveUpdate($id){
        
        $correction = CorrectionRequest::with(['attendance', 'breaks'])
            ->where('attendance_id',$id)
            ->latest()
            ->firstOrFail();

        $attendance = $correction->attendance;

        $correction->update(['status' => 'approved']);

        $attendance->update([
        'clock_in'  => $correction->new_clock_in,
        'clock_out' => $correction->new_clock_out,
        'remarks'   => $correction->remarks,
        'is_correction_pending' => false,
    ]);

        $attendance->breaks()->delete();

        foreach ($correction->breaks as $break) {
            $attendance->breaks()->create([
                'break_start' => $break->break_start,
                'break_end'   => $break->break_end,
            ]);
        }

        return redirect()
            ->route('admin.approve', $attendance->id)
            ->with('message', '修正依頼を承認しました。');
    }
}
