<?php

return [

    /*
    |--------------------------------------------------------------------------
    | BLOCKCHAIN NETWORK
    |--------------------------------------------------------------------------
    */

    'network_id' => env(
        'BLOCKCHAIN_NETWORK_ID',
        'hrd-private-blockchain'
    ),

    /*
    |--------------------------------------------------------------------------
    | CURRENT NODE
    |--------------------------------------------------------------------------
    */

    'node_id' => env(
        'BLOCKCHAIN_NODE_ID',
        'main'
    ),

    /*
    |--------------------------------------------------------------------------
    | NETWORK AUTHENTICATION
    |--------------------------------------------------------------------------
    */

    'token' => env(
        'BLOCKCHAIN_NETWORK_TOKEN'
    ),

    /*
    |--------------------------------------------------------------------------
    | HTTP CONFIGURATION
    |--------------------------------------------------------------------------
    */

    'http_timeout' => (int) env(
        'BLOCKCHAIN_HTTP_TIMEOUT',
        10
    ),

    /*
    |--------------------------------------------------------------------------
    | DIGITAL SIGNATURE CONFIGURATION
    |--------------------------------------------------------------------------
    */

    'signature' => [

        'algorithm' => 'Ed25519',

        'private_key_path' => env(
            'BLOCKCHAIN_PRIVATE_KEY_PATH'
        ),

    ],

    /*
    |--------------------------------------------------------------------------
    | BOOTSTRAP CONFIGURATION
    |--------------------------------------------------------------------------
    */

    'bootstrap' => [

        'enabled' => env(
            'BLOCKCHAIN_BOOTSTRAP_ENABLED',
            false
        ),

        'token' => env(
            'BLOCKCHAIN_BOOTSTRAP_TOKEN'
        ),

        'height' => (int) env(
            'BLOCKCHAIN_BOOTSTRAP_HEIGHT',
            0
        ),

        'hash' => env(
            'BLOCKCHAIN_BOOTSTRAP_HASH'
        ),

    ],

    /*
    |--------------------------------------------------------------------------
    | CONSENSUS CONFIGURATION
    |--------------------------------------------------------------------------
    */

    'consensus' => [

        'minimum_votes' => (int) env(
            'BLOCKCHAIN_CONSENSUS_MIN_VOTES',
            2
        ),

    ],

    /*
    |--------------------------------------------------------------------------
    | BLOCKCHAIN NODE REGISTRY
    |--------------------------------------------------------------------------
    */

    'nodes' => [

        /*
        |--------------------------------------------------------------------------
        | NODE 1
        |--------------------------------------------------------------------------
        */

        'node-1' => [

            'name' => 'Blockchain Node 1',

            'connection' => 'blockchain_node_1',

            'url' => env(
                'BLOCKCHAIN_NODE_1_URL',
                'http://127.0.0.1:8001'
            ),

            'public_key' =>
                'PTdi2rsgc64wV+nBTl20+QdcgHIFwuGvLDhlz87PQjk=',

        ],

        /*
        |--------------------------------------------------------------------------
        | NODE 2
        |--------------------------------------------------------------------------
        */

        'node-2' => [

            'name' => 'Blockchain Node 2',

            'connection' => 'blockchain_node_2',

            'url' => env(
                'BLOCKCHAIN_NODE_2_URL',
                'http://127.0.0.1:8002'
            ),

            'public_key' =>
                'swFM8pyhZ65JKb51iL6HrGaQ5frXrsxgogbq5cB4R4s=',

        ],

        /*
        |--------------------------------------------------------------------------
        | NODE 3
        |--------------------------------------------------------------------------
        */

        'node-3' => [

            'name' => 'Blockchain Node 3',

            'connection' => 'blockchain_node_3',

            'url' => env(
                'BLOCKCHAIN_NODE_3_URL',
                'http://127.0.0.1:8003'
            ),

            'public_key' =>
                'RFsmaEFpss2EQ5Cxz3r3GbPsPSVoaqAQpSDUYOgHGIg=',

        ],

    ],

];