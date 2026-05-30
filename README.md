# simple_sample_laravel
## 環境構築
```bash
# 立ち上げ
docker compose up -d

# http://localhost/ にアクセスして `File not found.` が出れば成功

# laravelをインストール
docker compose exec app bash
cd /src
## ---既にapp下が構築されている場合は不要---
## `Project directory "/src/." is not empty.` となるので一旦サブディレクトリにインストールしてコピーする
mkdir laravel
cd laravel
composer create-project "laravel/laravel=12.*" . --prefer-dist
mv laravel/* ./
mv laravel/.* ./
rm laravel -rf
## ---ここまで---
## そのまま依存関係のインストール
composer install
npm install
## storageフォルダにwww-dateが書き込めるように権限を付与
chmod -R guo+w storage
## storageにある画像をpublicから見せるためのシンボリックリンクを貼る
php artisan storage:link
```

DB設定を書き換え
```ini:.env
# DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=password
```
```bash
# マイグレーション
php artisan migrate
```

http://localhost/ にアクセスして `Let's get started` が出れば成功

## 認証機能
```bash
# breezeを導入
composer require laravel/breeze --dev
# bladeテンプレートで認証機能を作る
php artisan breeze:install blade
npm install
php artisan migrate
```

## UserにメモのCRUDを追加
```bash
# テーブル,モデルなどを作成
php artisan make:model UserMemo -a
php artisan migrate
```
