<?php

return [
    /*
    | Gemini connection. The key is read ONLY from the server environment
    | (Render dashboard / local .env). It is never sent to the browser or the app.
    */
    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
        // Use the model AI Studio lists for your key. Model names change, so this is an env var.
        'model' => env('GEMINI_MODEL', 'gemini-flash-latest'),
        'base_url' => 'https://generativelanguage.googleapis.com/v1beta',
        'connect_timeout' => 5,
        // Must stay below PHP's 30 second max_execution_time in the Docker image.
        'timeout' => (int) env('GEMINI_TIMEOUT', 20),
        'max_output_tokens' => 1024,
        'temperature' => 0.8,
    ],

    'max_message_length' => 1000,   // characters per message
    'history_messages' => 20,       // earlier messages sent to Gemini for context
    'per_minute' => 8,              // messages per user per minute
    'per_user_daily' => (int) env('CHAT_USER_DAILY_LIMIT', 50),

    // The free tier quota is shared by ALL users of your project, so cap the total too.
    // Set this a bit below the daily limit AI Studio shows for your model.
    'global_daily' => (int) env('CHAT_GLOBAL_DAILY_LIMIT', 300),
];
