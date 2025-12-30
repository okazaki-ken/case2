@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/detail.css') }}">
@endsection

@section('content')

<div class="top">
    <div class="top__line"></div>
    <span class="top_name">勤怠詳細（修正依頼）</span>
</div>

<table class="table">

    <tr class="table__line">
        <th class="table__label">名前</th>
        <td class="table__value">
            {{ $attendance->user->name }}
        </td>
    </tr>

    <tr class="table__line">
        <th class="table__label">日付</th>
        <td class="table__value">
            <span>{{ $attendance->work_date->format('Y年') }}</span>
            <span>{{ $attendance->work_date->format('n月j日') }}</span>
        </td>
    </tr>

    <tr class="table__line">
        <th class="table__label">出勤・退勤</th>
        <td class="table__value">
            <span>{{ $displayClockIn }}</span>
            <span class="time-range__separator">～</span>
            <span>{{ $displayClockOut }}</span>
        </td>
    </tr>

    @foreach ($displayBreaks as $index => $break)
    <tr class="table__line">
        <th class="table__label">
            {{ $index === 0 ? '休憩' : '休憩' . ($index + 1) }}
        </th>
        <td class="table__value">
            <span>{{ $break->break_start }}</span>
            <span class="time-range__separator">～</span>
            <span>{{ $break->break_end }}</span>
        </td>
    </tr>
    @endforeach

    <tr class="table__line">
        <th class="table__label">備考</th>
        <td class="table__value">
            <p>{{ $correction->remarks ?? '' }}</p>
        </td>
    </tr>

</table>

{{-- ここから承認ボタン --}}
@if ($correction->status === 'pending')
    <form action="{{ route('correction.approve', $attendance->id) }}" method="post">
        @csrf
        <div class="submit-wrapper">
            <button class="submit">承認</button>
        </div>
    </form>
@else
    <div class="submit-wrapper">
        <div class="status-box">
            {{ $correction->status === 'approved' ? '承認済み' : '却下済み' }}
        </div>
    </div>
@endif

@endsection
