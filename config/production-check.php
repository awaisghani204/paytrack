<?php

return [
    'debug_mode_off' => !config('app.debug'),
    'env_is_production' => config('app.env') === 'production',
    'app_key_set' => !empty(config('app.key')),
];
