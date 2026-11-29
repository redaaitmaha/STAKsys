<?php

use Illuminate\Support\Facades\Schema;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

Schema::dropIfExists('messages');
Schema::dropIfExists('conversation_participants');
Schema::dropIfExists('conversations');
Schema::dropIfExists('stax_notifications');

echo "Old messaging tables dropped.\n";
