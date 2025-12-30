@extends('layouts.app2')

@section('css')
<link rel="stylesheet" href="{{ asset('css/verify-email.css') }}">
@endsection

@section('content')
<div class="comment">登録していただいたメールアドレスに認証メールをお送りしました。
    <br>メール認証を完了してください。
</div>

    <!--  開発用：MailHogへのリンク -->
        <a href="http://localhost:8025" target="_blank">認証はこちら</a>


<form method="POST" action="{{ route('verification.send') }}">
    @csrf
    <button type="submit">認証メールを再送する</button>
</form>
@endsection
