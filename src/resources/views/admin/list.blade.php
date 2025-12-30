@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/monthly.css') }}">
@endsection

@section('content')
<div class="top">
    <div class="top__line"></div>
    <span class="top_name">{{ $displayDay -> format('Y年m月d日') }}の勤怠</span>
</div>

<div class="container">
    <div class="container__bar">
        <a href="{{ route('admin.index', ['day' => $prevDay]) }}">
            <img src="{{ asset('images/pre.png') }}" alt="前月">
            前日
        </a>

        <h2><img src="{{ asset('images/icon.png') }}" alt="ロゴ">{{ $displayDay-> format('Y/m/d') }}</h2>

        <a href="{{ route('admin.index', ['day' => $nextDay]) }}">
            翌日 
            <img src="{{ asset('images/next.png') }}" alt="翌月">
        </a>
    </div>

    <table class="table">
        <thead>
            <tr class="table__head">
                <th class="table__head-text">名前</th>
                <th class="table__head-text">出勤</th>
                <th class="table__head-text">退勤</th>
                <th class="table__head-text">休憩</th>
                <th class="table__head-text">合計</th>
                <th class="table__head-text">詳細</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($attendances as $attendance)               
                <tr class="table__body">
                    <td class="table__body-text">{{ $attendance->user->name }}</td>
                    <td class="table__body-text">{{ $attendance->clock_in}}</td>
                    <td class="table__body-text">{{ $attendance->clock_out}}</td>
                    <td class="table__body-text">{{ $attendance->total_break_time_formatted }}</td>
                    <td class="table__body-text">{{ $attendance->total_work }}</td>
                    <td class="table__body-text">
                        <a href="{{route('admin.detail',$attendance->id) }}">詳細</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection