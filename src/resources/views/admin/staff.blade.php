@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/staff.css') }}">
@endsection

@section('content')
<div class="top">
    <div class="top__line"></div>
    <span class="top_name">スタッフ一覧</span>
</div>

<div class="container">
    
    <table class="table">
        <thead>
            <tr class="table__head">
                <th class="table__head-text">名前</th>
                <th class="table__head-text">メールアドレス</th>
                <th class="table__head-text">月次勤怠</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr class="table__body">
                    <td class="table__body-text">{{ $user->name }}</td>
                    <td class="table__body-text">{{ $user->email }}</td>
                    <td class="table__body-text">
                        <a href="{{ route('admin.monthly', $user->id) }}">詳細</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection