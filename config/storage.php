<?php
// 存储配置
return [
    'default' => env('STORAGE_DRIVER', 'local'),
    
    'disks' => [
        'local' => [
            'driver' => 'local',
            'root'   => public_path('uploads'),
            'url'    => '/uploads',
            'visibility' => 'public',
        ],
        'cos' => [
            'driver'      => 'cos',
            'region'      => env('COS_REGION', 'ap-beijing'),
            'bucket'      => env('COS_BUCKET', ''),
            'secret_id'   => env('COS_SECRET_ID', ''),
            'secret_key'  => env('COS_SECRET_KEY', ''),
            'url'         => env('COS_URL', ''),
            'cdn_url'     => env('COS_CDN_URL', ''),
        ],
    ],
];
