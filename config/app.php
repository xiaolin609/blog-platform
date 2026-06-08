<?php
// 应用配置
return [
    // 应用名称
    'app_name' => '现代博客平台',
    
    // 应用版本
    'app_version' => '1.0.0',
    
    // 应用时区
    'default_timezone' => 'Asia/Shanghai',
    
    // 应用密钥
    'app_key' => '',
    
    // 是否开启调试模式
    'debug' => env('APP_DEBUG', false),
    
    // 应用编码
    'charset' => 'utf-8',
    
    // 路由配置
    'route_complete_match' => false,
    'route_config_file' => 'routes',
    'route_annotation' => true,
];
