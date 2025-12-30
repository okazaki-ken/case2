@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/list.css') }}">
@endsection

@section('content')
<div class="top">
    <div class="top__line"></div>
    <span class="top_name">申請一覧</span>
</div>

<div class="approval">
    <a href="{{ route('correction_request.list') }}"
       class="approval_wait tab-link {{ $status === 'pending' ? 'active' : '' }}">
       承認待ち
    </a>

    <a href="{{ route('correction_request.list', ['status' => 'approved']) }}"
       class="approval_end tab-link {{ $status === 'approved' ? 'active' : '' }}">
       承認済み
    </a>
</div>


<div class="separator-line"></div>

<table class="table">
        <thead>
            <tr class="table__head">
                <th class="table__head-text text-center">状態</th>
                <th class="table__head-text text-left">名前</th>
                <th class="table__head-text text-left">対象日時</th>
                <th class="table__head-text text-left">申請理由</th>
                <th class="table__head-text text-left">申請日時</th>
                <th class="table__head-text text-center">詳細</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($lists as $list)
                <tr class="table__body">
                    <td class="table__body-text text-center">
                        {{ $list->status === 'pending' ? '承認待ち' : '承認済み' }}
                    </td>
                    <td class="table__body-text text-left">{{$list->user->name}}</td>
                    <td class="table__body-text text-left">{{$list->attendance->work_date->format('Y/m/d')}}</td>
                    <td class="table__body-text text-left">{{$list->remarks}}</td>
                    <td class="table__body-text text-left">{{$list->created_at->format('Y/m/d')}}</td>
                    @auth
                        @if(auth()->user()->is_admin)
                            <td class="table__body-text text-center">
                                <a href="{{ route('admin.approve',$list->attendance->id) }}">詳細</a>
                            </td>
                        @else
                            <td class="table__body-text text-center">
                                <a href="{{ route('attendance.detail',$list->attendance->id) }}">詳細</a>
                            </td>
                        @endif
                    @endauth
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection