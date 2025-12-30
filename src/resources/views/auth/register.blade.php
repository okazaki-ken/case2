@extends('layouts.app2')

@section('css')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')

<div class="content">
    <div class="content__heder">
        <h2>会員登録</h2>
    </div>

    <form action="/register" method="post" class="form">
        @csrf
        <div class="from__group">


            <div class="from__group--title">
                <div class="from__text">名前</div>
                <div class="from__input">
                    <input type="text" name="name" value="{{ old('name') }}"> 
                </div>        
                <div class="form__error">
                    @error('name')
                    {{ $message }}
                    @enderror
                </div>
            </div>

            <div class="from__group--title">
                <div class="from__text">メールアドレス</div>
                <div class="from__input">
                    <input type="email" name="email" value="{{ old('email') }}">
                </div>
                <div class="form__error">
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
                <div class="form__error">
                    @error('password')
                    {{ $message }}
                    @enderror
                </div>
            </div>

            <div class="from__group--title">
                <div class="from__text">パスワード確認用</div>
                <div class="from__input">
                    <input type="password" name="password_confirmation" >
                </div>
            </div>

            <div class="from__button">
                <button class="from__button-submit">登録する</button>
            </div>
        </div>
    </form>
    <div class="login">
        <a href="/login" class="login__text" >ログインはこちら</a>
    </div>
</div>

@endsection