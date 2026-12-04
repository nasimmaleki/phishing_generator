<?php

return [
    // Connection protocol. It can be: http or bolt
    'protocol' => env('NEO4J_PROTOCOL', 'http'),

    'host'     => env('NEO4J_HOST', 'localhost'),
    'port'     => env('NEO4J_PORT', '4051'),
    'username' => env('NEO4J_USERNAME', 'neo4j'),
    'password' => env('NEO4J_PASSWORD'),
];
