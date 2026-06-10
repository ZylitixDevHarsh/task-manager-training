<?php

if (!function_exists('defaultDB')) {
    function defaultDB()
    {
        $db = config('db');
        if ($db) {
            config(['database.connections.primary.host' => $db['hostname']]);
            config(['database.connections.primary.database' => $db['database']]);
            config(['database.connections.primary.username' => $db['username']]);
            config(['database.connections.primary.password' => $db['password']]);
        }
    }
}