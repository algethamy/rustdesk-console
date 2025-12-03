<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

// Create Laravel application instance
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    // Test the external database connection
    $peers = DB::connection('sqlite_external')->select('SELECT * FROM peer LIMIT 1');
    
    if (count($peers) > 0) {
        echo "Database connection successful!\n";
        echo "First peer ID: " . $peers[0]->id . "\n";
    } else {
        echo "Database connection successful but no peers found\n";
    }
} catch (Exception $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
}

// Test the Peer model
use App\Models\Peer;

try {
    $peer = Peer::first();
    if ($peer) {
        echo "Peer model works! ID: " . $peer->id . "\n";
    } else {
        echo "Peer model works but no peers found\n";
    }
} catch (Exception $e) {
    echo "Peer model failed: " . $e->getMessage() . "\n";
}