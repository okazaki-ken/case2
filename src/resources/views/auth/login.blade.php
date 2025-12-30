@extends('layouts.app2')

@section('css')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('content')

<div class="content">
    <div class="content__heder">
        <h2>ログイン</h2>
    </div>

    <form action="/login" method="post" class="form">
        @csrf
        <div class="from__group">            

            <div class="from__group--title">
                <div class="from__text">メールアドレス</div>
                <div class="from__input">
                    <input type="email" name="email" value="{{ old('email') }}">
                </div>
                <div class="from__error">
                    @error('email')
                    {{ $message }}
                    @enderror
                </div>
            </div>

            <div class="from__group--title">
                <div class="from__text">パスワード</div>
                <div class="from__input">
                    <input type="password" name="password">
                </div>
                <div class="from__error">
                    @error('password')
                    {{ $message }}
                    @enderror
                </div>
            </div>
            

            <div class="from__button">
                <button class="from__button-submit">ログインする</button>
            </div>
        </div>
    </form>
    <div class="register">
        <a href="/register" calss="register__text">会員登録はこちら</a>
    </div>
</div>

@endsection