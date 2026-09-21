php artisan vendor:publish --tag=lfm_config
php artisan vendor:publish --tag=lfm_public
php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider"
php artisan storage:link
ls -l public | grep storage -- confirm storage link
