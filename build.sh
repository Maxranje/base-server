#!/bin/bash

set -e

echo "开始安装 Composer 依赖..."

# 定义常量
COMPOSER_INSTALLER_URL="https://install.phpcomposer.com/installer"
COMPOSER_CHINA_MIRROR="https://mirrors.aliyun.com/composer/"
COMPOSER_EXPECTED_SIGNATURE=$(curl -s https://composer.github.io/installer.sig)

# 检查 Composer 是否安装
if ! command -v composer &> /dev/null; then
    echo "未安装 Composer，正在安装..."
    
    # 检查PHP是否安装
    if ! command -v php &> /dev/null; then
        echo "错误：PHP未安装，请先安装PHP！"
        exit 1
    fi
    
    # 检查PHP版本
    PHP_VERSION=$(php -r "echo PHP_VERSION_ID;")
    if [ "$PHP_VERSION" -lt 70300 ]; then
        echo "警告：PHP版本低于7.3，Composer可能无法正常工作"
    fi
    
    # 创建临时目录
    TMP_DIR=$(mktemp -d)
    cd "$TMP_DIR"
    
    # 下载Composer安装器
    echo "下载Composer安装器..."
    if ! curl -sS -o composer-setup.php "$COMPOSER_INSTALLER_URL"; then
        echo "错误：无法下载Composer安装器，尝试备用地址..."
        curl -sS -o composer-setup.php https://getcomposer.org/installer
    fi
    
    # 验证安装器签名（可选）
    if [ -n "$COMPOSER_EXPECTED_SIGNATURE" ]; then
        ACTUAL_SIGNATURE=$(php -r "echo hash_file('sha384', 'composer-setup.php');")
        if [ "$EXPECTED_SIGNATURE" != "$ACTUAL_SIGNATURE" ]; then
            echo "错误：Composer安装器签名验证失败！"
            rm composer-setup.php
            exit 1
        fi
    fi
    
    # 安装Composer
    echo "安装Composer..."
    php composer-setup.php --install-dir=/usr/local/bin --filename=composer
    
    # 清理临时文件
    rm composer-setup.php
    cd -
    rmdir "$TMP_DIR"
    
    # 验证安装
    if ! command -v composer &> /dev/null; then
        echo "错误：Composer安装失败！"
        exit 1
    fi
    
    echo "Composer安装成功！版本：$(composer --version | head -n1)"
    
    # 配置中国镜像源
    echo "配置中国镜像源..."
    composer config -g repo.packagist composer "$COMPOSER_CHINA_MIRROR"
    
    # 禁用安全提示（可选）
    composer config -g secure-http false
    
    echo "Composer镜像源已配置为阿里云"
fi

# 显示当前Composer配置
echo "当前Composer配置："
composer config -g -l | grep -E "(repo.packagist|secure-http)" || true

# 设置环境变量（如果需要）
if [ -z "$COMPOSER_HOME" ]; then
    export COMPOSER_HOME="$HOME/.config/composer"
fi

# 安装依赖
echo "开始安装项目依赖..."
if [ "$APP_ENV" = "production" ]; then
    echo "生产环境：安装仅生产依赖"
    composer install --no-dev --optimize-autoloader --no-interaction --no-progress --prefer-dist
else
    echo "开发环境：安装所有依赖"
    composer install --optimize-autoloader --no-interaction --no-progress --prefer-dist
fi

# 优化自动加载（生产环境）
if [ "$APP_ENV" = "production" ]; then
    echo "优化自动加载..."
    composer dump-autoload --optimize --no-dev
fi

echo "依赖安装完成！"