<?php
$config = [
    'host' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'repository_db',
];

if (!function_exists('updateVideoStats')) {
    function updateVideoStats($videoId, $type)
    {
        // Your implementation to update video stats goes here
    }
}

$mysqli = new mysqli($config['host'], $config['username'], $config['password'], $config['database']);

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit;
}
?>
