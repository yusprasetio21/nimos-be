cd ~/bmkg/backend_met
git pull
echo 'git pull'
composer install
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
supervisorctl restart all
echo 'Deploy finished.'
