# ベースイメージ
FROM php:8.2-fpm

# 必要なPHP拡張機能をインストール
RUN docker-php-ext-install pdo_mysql mysqli

# Redis拡張機能をインストール
RUN pecl install redis && docker-php-ext-enable redis

# OpenSSHサーバーをインストール
RUN apt-get update && apt-get install -y openssh-server

# SSH接続用のユーザーを作成 (パスワードは 'password')
RUN useradd -m -s /bin/bash sshuser && echo "sshuser:password" | chpasswd

# SSHの設定
RUN mkdir -p /var/run/sshd
RUN sed -i 's/#PermitRootLogin prohibit-password/PermitRootLogin no/' /etc/ssh/sshd_config
RUN sed -i 's/#PasswordAuthentication yes/PasswordAuthentication yes/' /etc/ssh/sshd_config

# SSHポートを公開
EXPOSE 22

# コンテナ起動時にSSHサーバーも起動
CMD service ssh start && php-fpm