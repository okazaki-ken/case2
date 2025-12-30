<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Breaktime;
use App\Models\CorrectionRequest;
use App\Models\CorrectionRequestBreaks;
use App\Http\Requests\CorrectionRequestRequest; 
use Carbon\Carbon;


class AttendanceController extends Controller
{
    public function handle(Request $request){

        switch ($request->action) {
            case 'clock_in':
                return $this->startAttendance();
            case 'break_start':
                return $this->startBreak();
            case 'break_end':
                return $this->endBreak();
            case 'clock_out':
                return $this->endAttendance();
            default:
                abort(400, 'Invalid action');
        }
    }

    private function startAttendance(){
        // 出勤処理
        $user =auth()->user();

        $existing =Attendance::where('user_id',$user->id)
            ->whereDate('work_date',now()->toDateString())
            ->first();

        if(!$existing){
            Attendance::create([
                'user_id'=>$user->id,
                'work_date'=>now()->toDateString(),
                'clock_in'=>now()->toTimeString(),
            ]);
        }

        return redirect()->route('attendance.index');
        
    }

    private function startBreak(){
        // 休憩開始処理
        $user = auth()->user();

        $attendance = Attendance::where('user_id',$user->id)
            ->whereDate('work_date',now()->toDateString())
            ->first();

        if($attendance){
            $attendance->breaks()->create([
                'break_start'=>now()->toTimeString(),
            ]);
        }

        return redirect()->route('attendance.index');

    }

    private function endBreak(){
        // 休憩終了処理
        $user =auth()->user();

        $attendance = Attendance::where('user_id',$user->id)
            ->today()
            ->first();

        //終了していない休憩レコードを取得
        $latestBreak = $attendance->breaks()
            ->whereNull('break_end')
            ->latest()
            ->first();

        if($latestBreak){
            $latestBreak->update([
                'break_end' =>now()->toTimeString(),
            ]);
        }
        
        return redirect()->route('attendance.index');
    }

    private function endAttendance(){
        // 退勤処理
        $user = auth()->user();

        $attendance = Attendance::where('user_id',$user->id)
            ->whereDate('work_date',now()->toDateString())
            ->first();

        $attendance ->update([
            'clock_out'=> now()->toTimeString(),
        ]);

        return redirect()->route('attendance.index');
    }

    //一覧の取得
    public function list(Request $request){

        //表示する月を取得。未指定なら今月
        $month = $request->input('month',Carbon::now()->format('Y-m'));
        $startOfMonth = Carbon::parse($month . '-01');
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        //月の日付リスト
        $days=[];
        for($work_date =$startOfMonth->copy(); $work_date->lte($endOfMonth); $work_date->addDay()){
            $days[] = $work_date->copy();
        }

        //当月の勤怠データを取得
        $attendances = Attendance::where('user_id',auth()->id())
            ->whereBetween('work_date',[$startOfMonth->format('Y-m-d'),$endOfMonth->format('Y-m-d')])
            ->get();

        //日付をキーにして整形
        $attendanceMap =$attendances->keyBy(function($attendance) {
            return $attendance->work_date->format('Y-m-d');
        });

        //前月・翌月リンク
        $prevMonth = $startOfMonth->copy()->subMonth()->format('Y-m');
        $nextMonth = $startOfMonth->copy()->addMonth()->format('Y-m');

        return view('monthly',compact('days','attendanceMap','startOfMonth','prevMonth','nextMonth'));
    }

    //日ごとの詳細
    public function show($id){
        $user = auth()->user();
        if (!is_numeric($id)) {
            $attendance = Attendance::firstOrCreate([
                    'user_id' => $user->id,
                    'work_date' => $id,
                ],
                [
                    'clock_in' => null,
                    'clock_out' => null,
                    'is_correction_pending' => false,
                ]
            );
            $attendance->load('breaks');

        } else {
            $attendance = Attendance::with(['breaks', 'correctionRequests.breaks'])
                ->findOrFail($id);
        }

        $correction = $attendance->correctionRequests()->latest()->first();

        $displayClockIn  = $correction->new_clock_in  ?? $attendance->clock_in;
        $displayClockOut = $correction->new_clock_out ?? $attendance->clock_out;

        $displayBreaks = $correction ? $correction->breaks : $attendance->breaks;

        $isCorrectionPending = $attendance->is_correction_pending;

        return view('detail', compact(
            'attendance',
            'correction',
            'displayClockIn',
            'displayClockOut',
            'displayBreaks',
            'isCorrectionPending'
        ));
    }

    //ユーザーからの修正依頼
    public function update(CorrectionRequestRequest $request,$id){
        $user =auth()->user();

        //修正依頼をtrueに
        $attendance = Attendance::findOrFail($id);
        
        $attendance->update([
             'is_correction_pending' => true,
        ]);

        $correctionRequest = $attendance->correctionRequests()->create([
            'user_id' => $user->id,
            'new_clock_in' =>$request->clock_in,
            'new_clock_out' => $request->clock_out,
            'remarks'  => $request->remarks,
            'status' => 'pending',
        ]);

        if ($request->has('breaks')) {
            foreach ($request->breaks as $break) {
                // 空行はスキップ
                if (empty($break['break_start']) && empty($break['break_end'])) {
                    continue;
                }
                $correctionRequest->breaks()->create([
                    'break_start' => $break['break_start'],
                    'break_end'   => $break['break_end'],
                ]);
            }
        }

        return redirect()->route('attendance.detail',$id);
    }
}
