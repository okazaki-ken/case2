<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Breaktime;
use App\Models\CorrectionRequest;
use App\Models\CorrectionRequestBreaks;
use Carbon\Carbon;

class AdminAttendanceController extends Controller
{
    public function index(Request $request){

        //日付の取得
        $day = $request->input('day',Carbon::now()->format('Y-m-d'));
        $displayDay = Carbon::parse($day);

        $prevDay = $displayDay->copy()->subDay()->format('Y-m-d');
        $nextDay = $displayDay->copy()->addDay()->format('Y-m-d');

        $attendances = Attendance::whereDate('work_date',$day)
            ->with(['user','breaks'])
            ->get();


        return view('admin.list',compact(
            'displayDay',
            'attendances',
            'prevDay',
            'nextDay'
        ));
    }

        //日ごとの詳細
    public function show($id){
        $attendance = Attendance::with([
            'user',
            'breaks',
            'correctionRequests.breaks'
        ])
        ->find($id);

        $displayDay =  $attendance ->work_date;


        $correction = $attendance->correctionRequests()->latest()->first();

        $displayClockIn  = $correction->new_clock_in  ?? $attendance->clock_in;
        $displayClockOut = $correction->new_clock_out ?? $attendance->clock_out;

        $displayBreaks = $correction ? $correction->breaks : $attendance->breaks;

        $isCorrectionPending = $attendance->is_correction_pending;

        return view('admin.detail', compact(
            'attendance',
            'displayDay',
            'correction',
            'displayClockIn',
            'displayClockOut',
            'displayBreaks',
            'isCorrectionPending'
        ));
    }

    public function staff(){
        $users = User::all();
        return view('admin.staff',compact('users'));
    }

    public function list(Request $request,$id){

        //表示する月を取得。未指定なら今月
        $month = $request->input('month',Carbon::now()->format('Y-m'));
        $startOfMonth = Carbon::parse($month . '-01');
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        //月の日付リスト
        $days=[];
        for($work_date =$startOfMonth->copy(); $work_date->lte($endOfMonth); $work_date->addDay()){
            $days[] = $work_date->copy();
        }

        $user = User::findOrFail($id);

        //当月の勤怠データを取得
        $attendances = Attendance::where('user_id',$user->id)
            ->whereBetween('work_date',[$startOfMonth->format('Y-m-d'),$endOfMonth->format('Y-m-d')])
            ->get();

        //日付をキーにして整形
        $attendanceMap =$attendances->keyBy(function($attendance) {
            return $attendance->work_date->format('Y-m-d');
        });

        //前月・翌月リンク
        $prevMonth = $startOfMonth->copy()->subMonth()->format('Y-m');
        $nextMonth = $startOfMonth->copy()->addMonth()->format('Y-m');

        return view('admin.monthly',compact(
            'user',
            'days',
            'attendanceMap',
            'startOfMonth',
            'prevMonth',
            'nextMonth'
        ));
    }

    //CSV出力
    public function exportCsv(Request $request){
        
        $userId = $request->input('user_id');
        $month  = $request->input('month', Carbon::now()->format('Y-m'));

        if (!$userId) {
            abort(400, 'user_id が必要です');
        }

        $user = User::findOrFail($userId);

        $startOfMonth = Carbon::parse($month . '-01');
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();

        $attendances = Attendance::with('breaks')
            ->where('user_id', $user->id)
            ->whereBetween('work_date', [
                $startOfMonth->format('Y-m-d'),
                $endOfMonth->format('Y-m-d')
            ])
            ->get()
            ->keyBy(function ($item) {
                return $item->work_date->format('Y-m-d');
            });

        $fileName = "{$user->name}_{$month}_attendance.csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = [
            '日付',
            '出勤',
            '退勤',
            '休憩',
            '合計'
        ];

        $callback = function () use ($attendances, $columns, $startOfMonth, $endOfMonth) {

            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, $columns);

            $day = $startOfMonth->copy();

            while ($day->lte($endOfMonth)) {

                $key = $day->format('Y-m-d');
                $attendance = $attendances->get($key);

                fputcsv($file, [
                    $day->format('Y-m-d'),
                    $attendance->clock_in  ?? '',
                    $attendance->clock_out ?? '',
                    $attendance->total_break_time_formatted ?? '',
                    $attendance->total_work ?? '',
                ]);

                $day->addDay();
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }



    //承認画面を表示
    public function approve($id){

        $correction = CorrectionRequest::with(['attendance', 'breaks'])
            ->where('attendance_id',$id)
            ->latest()
            ->firstOrFail();

        $attendance = $correction->attendance;

        $displayClockIn  = $correction->new_clock_in  ?? $attendance->clock_in;
        $displayClockOut = $correction->new_clock_out ?? $attendance->clock_out;

        $displayBreaks = $correction->breaks->count() > 0
            ? $correction->breaks
            : $attendance->breaks;

        $isCorrectionPending = $correction->status === 'pending';

        return view('admin.approve', compact(
            'attendance',
            'correction',
            'displayClockIn',
            'displayClockOut',
            'displayBreaks',
            'isCorrectionPending'
        ));
    }
}
