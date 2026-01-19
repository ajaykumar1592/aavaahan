#!/bin/bash

# Ensure we are in the right directory
# Run migrations (force for production)
php artisan migrate --force

# Start the application using artisan serve for simplicity on Railway
# or vendor/bin/heroku-php-apache2 if using the PHP buildpack.
# For Nixpacks, artisan serve is often the default fallback or explicitly used.
php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
