<?php

use Illuminate\Support\Str;
use Pdo\Mysql;

return [

    /*
    |--------------------------------------------------------------------------
    | DEFAULT DATABASE CONNECTION
    |--------------------------------------------------------------------------
    */

    'default' => env('DB_CONNECTION', 'sqlite'),

    /*
    |--------------------------------------------------------------------------
    | DATABASE CONNECTIONS
    |--------------------------------------------------------------------------
    */

    'connections' => [

        /*
        |--------------------------------------------------------------------------
        | SQLITE
        |--------------------------------------------------------------------------
        */

        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DB_URL'),
            'database' => env(
                'DB_DATABASE',
                database_path('database.sqlite')
            ),
            'prefix' => '',
            'foreign_key_constraints' => env(
                'DB_FOREIGN_KEYS',
                true
            ),
            'busy_timeout' => null,
            'journal_mode' => null,
            'synchronous' => null,
            'transaction_mode' => 'DEFERRED',
        ],

        /*
        |--------------------------------------------------------------------------
        | MYSQL - DATABASE OPERASIONAL HRD
        |--------------------------------------------------------------------------
        */

        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env(
                'DB_COLLATION',
                'utf8mb4_unicode_ci'
            ),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,

            'options' => extension_loaded('pdo_mysql')
                ? array_filter([
                    Mysql::ATTR_SSL_CA => env(
                        'MYSQL_ATTR_SSL_CA'
                    ),
                ])
                : [],
        ],

        /*
        |--------------------------------------------------------------------------
        | MARIADB
        |--------------------------------------------------------------------------
        */

        'mariadb' => [
            'driver' => 'mariadb',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env(
                'DB_COLLATION',
                'utf8mb4_unicode_ci'
            ),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,

            'options' => extension_loaded('pdo_mysql')
                ? array_filter([
                    Mysql::ATTR_SSL_CA => env(
                        'MYSQL_ATTR_SSL_CA'
                    ),
                ])
                : [],
        ],

        /*
        |--------------------------------------------------------------------------
        | POSTGRESQL
        |--------------------------------------------------------------------------
        */

        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => env('DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => env('DB_SSLMODE', 'prefer'),
        ],

        /*
        |--------------------------------------------------------------------------
        | SQL SERVER
        |--------------------------------------------------------------------------
        */

        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => env('DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,

            // 'encrypt' => env('DB_ENCRYPT', 'yes'),
            // 'trust_server_certificate' =>
            //     env('DB_TRUST_SERVER_CERTIFICATE', 'false'),
        ],

        /*
        |--------------------------------------------------------------------------
        | DATA WAREHOUSE - DATABASE OLAP
        |--------------------------------------------------------------------------
        */

        'warehouse' => [
            'driver' => 'mysql',

            'url' => env('DB_WAREHOUSE_URL'),

            'host' => env(
                'DB_WAREHOUSE_HOST',
                '127.0.0.1'
            ),

            'port' => env(
                'DB_WAREHOUSE_PORT',
                '3306'
            ),

            'database' => env(
                'DB_WAREHOUSE_DATABASE',
                'dw_penilaian_jabatan'
            ),

            'username' => env(
                'DB_WAREHOUSE_USERNAME',
                'root'
            ),

            'password' => env(
                'DB_WAREHOUSE_PASSWORD',
                ''
            ),

            'unix_socket' => env(
                'DB_WAREHOUSE_SOCKET',
                ''
            ),

            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
        ],

        /*
        |--------------------------------------------------------------------------
        | BLOCKCHAIN NODE 1
        |--------------------------------------------------------------------------
        |
        | Penyimpanan ledger independen untuk Node 1.
        |
        */

        'blockchain_node_1' => [
            'driver' => 'mysql',

            'url' => env(
                'BLOCKCHAIN_NODE_1_DB_URL'
            ),

            'host' => env(
                'BLOCKCHAIN_NODE_1_DB_HOST',
                '127.0.0.1'
            ),

            'port' => env(
                'BLOCKCHAIN_NODE_1_DB_PORT',
                '3306'
            ),

            'database' => env(
                'BLOCKCHAIN_NODE_1_DB_DATABASE',
                'blockchain_node_1'
            ),

            'username' => env(
                'BLOCKCHAIN_NODE_1_DB_USERNAME',
                'root'
            ),

            'password' => env(
                'BLOCKCHAIN_NODE_1_DB_PASSWORD',
                ''
            ),

            'unix_socket' => env(
                'BLOCKCHAIN_NODE_1_DB_SOCKET',
                ''
            ),

            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => 'InnoDB',
            'timezone' => '+00:00',
        ],

        /*
        |--------------------------------------------------------------------------
        | BLOCKCHAIN NODE 2
        |--------------------------------------------------------------------------
        |
        | Penyimpanan ledger independen untuk Node 2.
        |
        */

        'blockchain_node_2' => [
            'driver' => 'mysql',

            'url' => env(
                'BLOCKCHAIN_NODE_2_DB_URL'
            ),

            'host' => env(
                'BLOCKCHAIN_NODE_2_DB_HOST',
                '127.0.0.1'
            ),

            'port' => env(
                'BLOCKCHAIN_NODE_2_DB_PORT',
                '3306'
            ),

            'database' => env(
                'BLOCKCHAIN_NODE_2_DB_DATABASE',
                'blockchain_node_2'
            ),

            'username' => env(
                'BLOCKCHAIN_NODE_2_DB_USERNAME',
                'root'
            ),

            'password' => env(
                'BLOCKCHAIN_NODE_2_DB_PASSWORD',
                ''
            ),

            'unix_socket' => env(
                'BLOCKCHAIN_NODE_2_DB_SOCKET',
                ''
            ),

            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => 'InnoDB',
            'timezone' => '+00:00',
        ],

        /*
        |--------------------------------------------------------------------------
        | BLOCKCHAIN NODE 3
        |--------------------------------------------------------------------------
        |
        | Penyimpanan ledger independen untuk Node 3.
        |
        */

        'blockchain_node_3' => [
            'driver' => 'mysql',

            'url' => env(
                'BLOCKCHAIN_NODE_3_DB_URL'
            ),

            'host' => env(
                'BLOCKCHAIN_NODE_3_DB_HOST',
                '127.0.0.1'
            ),

            'port' => env(
                'BLOCKCHAIN_NODE_3_DB_PORT',
                '3306'
            ),

            'database' => env(
                'BLOCKCHAIN_NODE_3_DB_DATABASE',
                'blockchain_node_3'
            ),

            'username' => env(
                'BLOCKCHAIN_NODE_3_DB_USERNAME',
                'root'
            ),

            'password' => env(
                'BLOCKCHAIN_NODE_3_DB_PASSWORD',
                ''
            ),

            'unix_socket' => env(
                'BLOCKCHAIN_NODE_3_DB_SOCKET',
                ''
            ),

            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => 'InnoDB',
            'timezone' => '+00:00',
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | MIGRATION REPOSITORY TABLE
    |--------------------------------------------------------------------------
    */

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | REDIS DATABASES
    |--------------------------------------------------------------------------
    */

    'redis' => [

        'client' => env(
            'REDIS_CLIENT',
            'phpredis'
        ),

        'options' => [
            'cluster' => env(
                'REDIS_CLUSTER',
                'redis'
            ),

            'prefix' => env(
                'REDIS_PREFIX',
                Str::slug(
                    (string) env('APP_NAME', 'laravel')
                ).'-database-'
            ),

            'persistent' => env(
                'REDIS_PERSISTENT',
                false
            ),
        ],

        /*
        |--------------------------------------------------------------------------
        | DEFAULT REDIS
        |--------------------------------------------------------------------------
        */

        'default' => [
            'url' => env('REDIS_URL'),

            'host' => env(
                'REDIS_HOST',
                '127.0.0.1'
            ),

            'username' => env(
                'REDIS_USERNAME'
            ),

            'password' => env(
                'REDIS_PASSWORD'
            ),

            'port' => env(
                'REDIS_PORT',
                '6379'
            ),

            'database' => env(
                'REDIS_DB',
                '0'
            ),

            'max_retries' => env(
                'REDIS_MAX_RETRIES',
                3
            ),

            'backoff_algorithm' => env(
                'REDIS_BACKOFF_ALGORITHM',
                'decorrelated_jitter'
            ),

            'backoff_base' => env(
                'REDIS_BACKOFF_BASE',
                100
            ),

            'backoff_cap' => env(
                'REDIS_BACKOFF_CAP',
                1000
            ),
        ],

        /*
        |--------------------------------------------------------------------------
        | REDIS CACHE
        |--------------------------------------------------------------------------
        */

        'cache' => [
            'url' => env('REDIS_URL'),

            'host' => env(
                'REDIS_HOST',
                '127.0.0.1'
            ),

            'username' => env(
                'REDIS_USERNAME'
            ),

            'password' => env(
                'REDIS_PASSWORD'
            ),

            'port' => env(
                'REDIS_PORT',
                '6379'
            ),

            'database' => env(
                'REDIS_CACHE_DB',
                '1'
            ),

            'max_retries' => env(
                'REDIS_MAX_RETRIES',
                3
            ),

            'backoff_algorithm' => env(
                'REDIS_BACKOFF_ALGORITHM',
                'decorrelated_jitter'
            ),

            'backoff_base' => env(
                'REDIS_BACKOFF_BASE',
                100
            ),

            'backoff_cap' => env(
                'REDIS_BACKOFF_CAP',
                1000
            ),
        ],

    ],

];