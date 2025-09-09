#!/bin/bash

# Set permissions
chown -R dev:dev /var/www
chmod -R 755 /var/www/storage
chmod -R 755 /var/www/bootstrap/cache

# Add dev-tools to PATH for dev user
echo 'export PATH="$PATH:/usr/local/bin"' >> /home/dev/.bashrc

# Install PHP dependencies if composer.json exists and vendor doesn't
if [ -f /var/www/composer.json ] && [ ! -d /var/www/vendor ]; then
    echo "Installing PHP dependencies..."
    # Configure git safe directory for the dev user
    su - dev -c "git config --global --add safe.directory /var/www"
    su - dev -c "cd /var/www && composer install"
fi

# Install Node.js dependencies if package.json exists and node_modules doesn't
if [ -f /var/www/package.json ] && [ ! -d /var/www/node_modules ]; then
    echo "Installing Node.js dependencies..."
    su - dev -c "cd /var/www && npm install"
fi

# Start Laravel development server
echo "Starting Laravel development server..."
cd /var/www
git config --global --add safe.directory "*"
composer install --ignore-platform-req=ext-zip
exec su - dev -c "cd /var/www && php artisan serve --host=0.0.0.0 --port=80"
