<?php

return [
    'api_key' => env('AVALAI_API_KEY'),
    'model' => env('ALWIN_AVALAI_MODEL', 'gpt-4.1-mini'),
    'base_url' => env('ALWIN_AVALAI_BASE_URL', 'https://api.avalai.ir/v1'),
    'web' => env('ALWIN_AVALAI_WEB', '1'),
    'knowledge_file' => env('ALWIN_KNOWLEDGE_FILE'),
];
