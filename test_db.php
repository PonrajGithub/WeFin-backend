<?php
try {
    $pdo = new PDO('pgsql:host=xqittknsigivnddxotrh.supabase.co;port=5432;dbname=postgres;sslmode=require', 'postgres', 'Tomandjerry_123');
    echo "Success\n";
} catch(Exception $e) {
    echo "PDO Error: " . $e->getMessage() . "\n";
}
