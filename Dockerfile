FROM php:8.4-cli

# 安装系统依赖：git（composer 需要）、unzip（composer 需要）、其他工具
RUN apt-get update && apt-get install -y \
        git \
        unzip \
        libzip-dev \
    && rm -rf /var/lib/apt/lists/*

# 安装 Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 安装 Xdebug（覆盖率驱动）
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && echo "xdebug.mode=coverage" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

# 安装 Zip 扩展（Composer 需要）
RUN docker-php-ext-install zip

# 验证
RUN php -v && php -m | grep -i xdebug && composer --version

WORKDIR /workspace