# 勤怠管理アプリ(商品管理ページ)

## 環境構築
**Dockerビルド**
1. `git clone https://github.com/okazaki-ken/case1_FM.git`
2. DockerDesktopアプリを立ち上げる
3. `docker-compose up -d --build`

＊MySQLは、OSによって起動しない場合があるので、それぞれのPCに併せてdocker-compose.ymlファイルを編集してください。

**Laravel環境構築**
1. `docker-compose exec php bash`
2. `composer install`
3. 「.env.example」ファイルを 「.env」ファイルに命名を変更。または、新しく.envファイルを作成
4. .envに以下の環境変数を追加
``` 
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="test@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```
5. アプリケーションキーの作成
``` bash
php artisan key:generate
```

6. マイグレーションの実行
``` bash
php artisan migrate
```

7. シーディングの実行
``` bash
php artisan db:seed
```

## 開発用ダミーログイン情報
※ 開発・確認用のため、本番環境では使用しないでください。
※ 管理者・一般ユーザーで表示内容や操作権限が異なります。

### 管理者ログイン
- URL：http://localhost/login/admin
- Email：admin@example.com
- Password：password123

### 一般ユーザーログイン
- URL：http://localhost/login

- 名前：ユーザー1
- Email：user@example.com
- Password：password123

- 名前：ユーザー2
- Email：user2@example.com
- Password：password123

### ダミーデータ生成方法
Laravel環境構築手順の  
「6. マイグレーション実行」「7. シーディング実行」により  
ダミーデータが生成されます。
ダミーデータはユーザー他に、実行日から過去30日間中、
25日間のランダムな勤務日が作成されます。

**開発用メール確認**
本アプリでは、会員登録時にメール認証を行います。
Docker コンテナで MailHog が既に設定されている場合、起動するだけで利用可能です。
 `docker-compose up -d mailhog`

Web UIにアクセスしてメールを確認
http://localhost:8025

Laravel は .env 設定に従って MailHog にメール送信します。
注意: 本番運用では MailHog は使用せず、SMTP サーバーを使用してください。

## 使用技術(実行環境)
・PHP 8.0
・Laravel 8.1
・MySQL 8.0

## ER図
![ER図](docs/er-diagram.png)


## URL
- 開発環境：http://localhost/
- phpMyAdmin:：http://localhost:8080/

## 他
・後ほど追記予定# case2
