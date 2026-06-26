<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('platform:about', function (): void {
    $this->info('healthcare-operations-platform core API');
})->purpose('Show platform information');

