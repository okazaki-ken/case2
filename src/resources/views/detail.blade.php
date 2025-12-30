@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/detail.css') }}">
@endsection

@section('content')

<div class="top">
    <div class="top__line"></div>
    <span class="top_name">勤怠詳細</span>
</div>

<form action="{{ route('attendance.update', $attendance->id) }}" method="post">
    @csrf
    @method('PUT')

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

                @if ($isCorrectionPending)
                    <span>{{ $displayClockIn }}</span>
                    <span class="time-range__separator">～</span>
                    <span>{{ $displayClockOut }}</span>
                @else
                    <input type="text" name="clock_in" class="table__input"
                        value="{{ old('clock_in', $attendance->clock_in) }}">
                    <span class="time-range__separator">～</span>
                    <input type="text" name="clock_out" class="table__input"
                        value="{{ old('clock_out', $attendance->clock_out) }}">
                @endif

            </td>
        </tr>

        @foreach ($displayBreaks as $index => $break)
        <tr class="table__line">
            <th class="table__label">
                {{ $index === 0 ? '休憩' : '休憩'.($index+1) }}
            </th>
            <td class="table__value">

                @if ($isCorrectionPending)
                    <span>{{ $break->break_start }}</span>
                    <span class="time-range__separator">～</span>
                    <span>{{ $break->break_end }}</span>
                @else
                    <input type="text" name="breaks[{{ $index }}][break_start]" class="table__input"
                        value="{{ old("breaks.$index.break_start", $break->break_start) }}">
                    <span class="time-range__separator">～</span>
                    <input type="text" name="breaks[{{ $index }}][break_end]" class="table__input"
                        value="{{ old("breaks.$index.break_end", $break->break_end) }}">
                @endif

            </td>
        </tr>
        @endforeach

        @if (!$isCorrectionPending)
            @php $nextIndex = count($displayBreaks); @endphp
            <tr class="table__line">
                <th class="table__label">
                    {{ $nextIndex === 0 ? '休憩' : '休憩'.($nextIndex+1) }}
                </th>
                <td class="table__value">
                    <input type="text" name="breaks[{{ $nextIndex }}][break_start]" class="table__input">
                    <span class="time-range__separator">～</span>
                    <input type="text" name="breaks[{{ $nextIndex }}][break_end]" class="table__input">
                </td>
            </tr>
        @endif

        <tr class="table__line">
            <th class="table__label">備考</th>
            <td class="table__value">

                @if ($isCorrectionPending)
                    <p>{{ $correction->remarks ?? '' }}</p>
                @else
                     <textarea name="remarks" cols="20" rows="3">{{ old('remarks', $correction->remarks ?? '') }}</textarea>
                @endif

            </td>
        </tr>
    </table>

    @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach($errors->all() as $error)
                    @if (!empty($error))
                        <li>{{ $error }}</li>
                    @endif
                @endforeach
            </ul>
        </div>
    @endif

    @if ($isCorrectionPending)
        <p class="pending-message">※ 承認待ちのため修正はできません。</p>
    @else
        <div class="submit-wrapper">
            <button class="submit">修正</button>
        </div>
    @endif

</form>

@endsection
