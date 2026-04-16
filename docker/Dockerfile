FROM php:8.4-fpm

# Arguments defined in docker-compose.yml
ARG WWWGROUP

WORKDIR /var/www/html

ENV DEBIAN_FRONTEND noninteractive
ENV TZ=UTC

RUN ln -snf /usr/share/zoneinfo/$TZ /etc/localtime && echo $TZ > /etc/timezone

RUN apt-get update && apt-get install -y \
    gnupg \
    curl \
    ca-certificates \
    zip \
    unzip \
    git \
    libcap2-bin \
    libpng-dev \
    python3 \
    dnsutils \
    librsvg2-bin \
    fswatch \
    ffmpeg \
    &>/dev/null

RUN docker-php-ext-install bcmath gd pcntl &>/dev/null

RUN pecl install redis &>/dev/null \
    && docker-php-ext-enable redis &>/dev/null

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer &>/dev/null

RUN groupadd --force -g $WWWGROUP sail
RUN useradd -ms /bin/bash --no-user-group -g $WWWGROUP -u 1337 sail

COPY . /var/www/html

EXPOSE 80

ENTRYPOINT ["php", "artisan", "serve", "--host=0.0.0.0", "--port=80"]
