Dockerビルド
 `git clone git@github.com:sayuri071124/test.git`
 DockerDesktopアプリを立ち上げる
 `docker-compose up -d --build`

Laravel環境構築
  1. docker-compose exec php bash
  2. composer install
  3. .env.exampleファイルを.envファイルに変更
  4. .envに環境変数を追加
  DB_HOST=mysql
  DB_CONNECTION=mysql
  DB_PORT=3306
  DB_DATABASE=laravel_db
  DB_USERNAME=laravel_user
  DB_PASSWORD=laravel_pass
  5. php artisan key:generate
  6. php artisan magrate
  7. php artisan db:seed

使用技術（実行環境）
　mysql:8.0.26
　Laravel 8.83.8
　php 8.1.34

