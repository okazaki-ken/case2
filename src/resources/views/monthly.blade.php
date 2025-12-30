@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/monthly.css') }}">
@endsection

@section('content')
<div class="top">
    <div class="top__line"></div>
    <span class="top_name">勤怠一覧</span>
</div>

<div class="container">
    <div class="container__bar">
        <a href="{{ route('attendance.list', ['month' => $prevMonth]) }}">
            <img src="{{ asset('images/pre.png') }}" alt="前月">
            <span class="container__bar-text">前月</span>
        </a>
        <h2><img src="{{ asset('images/icon.png') }}" alt="ロゴ">{{ $startOfMonth->format('Y/m') }}</h2>
        <a href="{{ route('attendance.list', ['month' => $nextMonth]) }}">
            <span class="container__bar-text">翌月</span>
            <img src="{{ asset('images/next.png') }}" alt="翌月">
        </a>
    </div>

    <table class="table">
        <thead>
            <tr class="table__head">
                <th class="table__body-text table__body-date">日付</th>
                <th class="table__head-text">出勤</th>
                <th class="table__head-text">退勤</th>
                <th class="table__head-text">休憩</th>
                <th class="table__head-text">合計</th>
                <th class="table__head-text">詳細</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($days as $day)
                @php
                    $attendance = $attendanceMap[$day->format('Y-m-d')] ?? null;
                @endphp
                <tr class="table__body">
                    <td class="table__body-text table__body-date">{{ $day->isoFormat('MM/DD(ddd)') }}</td>
                    <td class="table__body-text">{{ $attendance->clock_in ?? '' }}</td>
                    <td class="table__body-text">{{ $attendance->clock_out ?? '' }}</td>
                    <td class="table__body-text">{{ $attendance->total_break_time_formatted ?? '' }}</td>
                    <td class="table__body-text">{{ $attendance->total_work ?? '' }}</td>
                    <td class="table__body-text">
                        <a href="{{route('attendance.detail',$attendance->id ?? $day->format('Y-m-d')) }}">詳細</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection