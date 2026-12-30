# Docker

- The host PHP version is older than this project requires, so PHP commands fail on the host. Run every PHP command (`php artisan`, `composer`, `vendor/bin/pint`, `vendor/bin/pest`) inside the `notificacao_php` container, including the ones other guidelines show without a prefix:
  - `docker compose exec -T notificacao_php php artisan test --compact`
  - `docker compose exec -T notificacao_php vendor/bin/pint --dirty --format agent`
