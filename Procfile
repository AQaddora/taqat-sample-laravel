release: /root/.nix-profile/bin/php artisan package:discover --ansi 2>/dev/null || true; /root/.nix-profile/bin/php artisan migrate --force 2>/dev/null || true
web: /root/.nix-profile/bin/php -d display_errors=0 -d log_errors=1 artisan serve --host=0.0.0.0 --port=$PORT
