FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
  git \
  curl \
  libpng-dev \
  libonig-dev \
  libxml2-dev \
  zip \
  unzip \
  libjpeg-dev \
  libfreetype6-dev \
  libwebp-dev \
  zlib1g-dev \
  pkg-config \
  vim \
  nano \
  htop \
  tree \
  wget \
  build-essential \
  python3 \
  python3-pip \
  libsqlite3-dev \
  libzip-dev \
  default-libmysqlclient-dev

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Configure GD extension
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_mysql pdo_sqlite mbstring exif pcntl bcmath gd zip

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install Node.js and npm
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - && \
  apt-get update && apt-get install -y nodejs && \
  apt-get clean && rm -rf /var/lib/apt/lists/*

# Configure logs
RUN mkdir -p /var/log/laravel

# Set working directory
WORKDIR /var/www

# Create system user
RUN useradd -G www-data,root -u 1000 -d /home/dev dev
RUN mkdir -p /home/dev/.composer && chown -R dev:dev /home/dev

# Copy configuration files
COPY development/docker/start.sh /usr/local/bin/start.sh
COPY development/docker/dev-tools.sh /usr/local/bin/dev-tools
RUN chmod +x /usr/local/bin/start.sh /usr/local/bin/dev-tools

EXPOSE 80
CMD ["/usr/local/bin/start.sh"]
