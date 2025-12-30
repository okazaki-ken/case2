@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance.css') }}">
@endsection

@section('content')

<div class="attendance">
  
  <!--出勤前の時-->      
  @if (!$attendanceToday)
    <div class="attendance__status">勤務外</div>
    <div class="attendance__data">{{ now()->isoFormat('Y年M月D日(ddd)') }}</div>
    <div class="attendance__time" id="time"></div>

    <div class="attendance__button">
      <form action="{{ route('attendance.action') }}" method="POST">
        @csrf
        <input type="hidden" name="action" value="clock_in">
        <button class="attendance_clock">出勤</button>
      </form>
    </div>

  <!-- 退勤済みの時 -->
  @elseif ($attendanceToday->clock_out)
    <div class="attendance__status">退勤済</div>
    <div class="attendance__data">{{ now()->isoFormat('Y年M月D日（ddd）') }}</div>
    <div class="attendance__time" id="time"></div>

    <div class="attendance__message">
      <p>お疲れ様でした。</p>
    </div>

  @else<!--出勤済みだが退勤前の場合-->

    <!--休憩入り済みだが、休憩終わり前の場合-->
    @if ($latestBreak && !$latestBreak->break_end)
      <div class="attendance__status">休憩中</div>
      <div class="attendance__data">{{ now()->isoFormat('Y年M月D日（ddd）') }}</div>
      <div class="attendance__time" id="time"></div>

      <div class="attendance__button">
        <form action="{{ route('attendance.action') }}" method="post">
          @csrf
          <input type="hidden" name="action" value="break_end">
          <button class="attendance_break">休憩戻</button>          
        </form>
      </div>

    <!--上記すべてに当てはまらない場合-->
    @else
      <div class="attendance__status">出勤中</div>
      <div class="attendance__data">{{ now()->isoFormat('Y年M月D日（ddd）') }}</div>
      <div class="attendance__time" id="time"></div>

      <div class="attendance__button">
        <form action="{{ route('attendance.action') }}" method="post">
          @csrf
          <input type="hidden" name="action" value="clock_out">
          <button class="attendance_clock">退勤</button>
        </form>

        <form action="{{ route('attendance.action') }}" method="post">
          @csrf
          <input type="hidden" name="action" value="break_start">
          <button class="attendance_break">休憩入</button>
        </form>        
      </div>        

    @endif

  @endif

</div>

<!--時間表示のJavaScript-->
<script>
function updateTime() {
  const now = new Date();
  const time =
    String(now.getHours()).padStart(2, '0') + ':' +
    String(now.getMinutes()).padStart(2, '0');
  document.getElementById('time').textContent = time;
}

// 初期表示
updateTime();
// 1分ごとに更新（60,000ミリ秒）
setInterval(updateTime, 60000);
</script>

@endsection