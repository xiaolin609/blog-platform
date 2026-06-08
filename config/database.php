<?php
// 数据库配置
return [
    'default' => env('DB_DRIVER', 'mysql'),
    'connections' => [
        'mysql' => [
            'type'        => 'mysql',
            'hostname'    => env('DB_HOST', '127.0.0.1'),
            'database'    => env('DB_NAME', 'blog_platform'),
            'username'    => env('DB_USER', 'root'),
            'password'    => env('DB_PASSWORD', ''),
            'hostport'    => env('DB_PORT', 3306),
            'charset'     => env('DB_CHARSET', 'utf8mb4'),
            'prefix'      => env('DB_PREFIX', 'blog_'),
            'debug'       => env('APP_DEBUG', false),
            'deploy'      => 0,
            'rw_separate' => false,
            'master_num'  => 1,
            'slave_no'    => '',
            'fields_strict' => true,
            'resultset_type' => 'array',
            'auto_timestamp' => true,
            'datetime_format' => 'Y-m-d H:i:s',
        ],
    ],
];
