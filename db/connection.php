<?php

function getDB() {
    static $db = null;

    if ($db === null) {
        $db = new SQLite3(__DIR__ . '/flamingo.db');
    }

    return $db;
}
