    <!DOCTYPE html>
    <html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>勤怠管理</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/santize.css') }}">
        <link rel="stylesheet" href="{{ asset('css/common.css') }}">
        @yield('css')
    </head>
    <body>
        <header class="header">
            <div class="header__inner">
                <div class="header__log">
                    <a href="">
                        <img src="{{ asset('images/logo.png') }}" alt="ロゴ">
                    </a>
                </div>
                <nav>
                    <ul class="header-nav">
                        @auth
                            @if(auth()->user()->is_admin)
                                <li class="header-nav__top">
                                    <a href="{{ route('admin.index') }}">勤怠一覧</a>                        
                                </li>
                                <li class="header-nav__list">
                                    <a href="{{ route('admin.staff') }}"> スタッフ一覧</a>
                                </li>
                                <li class="header-nav__application">
                                    <a href="{{ route('correction_request.list') }}">申請一覧</a>
                                </li>
                            @else
                                <li class="header-nav__top">
                                    <a href="{{ route('attendance.index') }}">勤怠</a>                        
                                </li>
                                <li class="header-nav__list">
                                    <a href="{{ route('attendance.list') }}"> 勤怠一覧</a>
                                </li>
                                <li class="header-nav__application">
                                    <a href="{{ route('correction_request.list') }}">申請</a>
                                </li>
                            @endif
                       
                            <li class="header-nav__logout">
                                <form action="/logout" method="post">
                                @csrf
                                    <button class="header-nav__button logout-link">ログアウト</button>
                                </form>
                            </li>
                         @endauth
                    </ul>
                </nav>            
            </div>
        </header>

        <main>
            @yield('content')
        </main>
        
    </body>
    </html>