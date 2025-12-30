<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>勤怠管理</title>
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
                        
        </div>
    </header>

    <main>
        @yield('content')
    </main>
    
</body>
</html>