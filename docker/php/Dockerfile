FROM php:8.3-fpm

# 最低限必要なLinuxツール（Composerの解凍などに必須）
RUN apt-get update \
    && apt-get install -y \
    git \
    zip \
    unzip \
    nodejs \
    npm

# LaravelがMySQLと通信するためのプラグイン
RUN docker-php-ext-install pdo_mysql

# Composerのインストール
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 作業ディレクトリの設定
WORKDIR /src

# Laravelのログ書き込み権限の付与
# コンテナ起動時に確実に権限を持たせるため、空のフォルダを作って書き込み権限を与える
RUN mkdir -p /src/storage /src/bootstrap/cache \
    && chown -R www-data:www-data /src/storage /src/bootstrap/cache
