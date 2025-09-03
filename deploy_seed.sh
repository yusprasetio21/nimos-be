./vendor/bin/sail artisan optimize:clear
./vendor/bin/sail artisan optimize
./vendor/bin/sail artisan octane:reload
./vendor/bin/sail composer install
./vendor/bin/sail composer update
./vendor/bin/sail artisan migrate:fresh --seed
printf '\n\n\n' | ./vendor/bin/sail artisan passport:client --password
./vendor/bin/sail artisan passport:keys
./vendor/bin/sail artisan optimize:clear
./vendor/bin/sail artisan optimize
./vendor/bin/sail artisan octane:reload
