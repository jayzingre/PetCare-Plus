<?php
/*
 * PetCare AI configuration.
 * For a real, general-purpose AI assistant set OPENAI_API_KEY in Apache/PHP's
 * environment. Never put a secret in JavaScript or expose it in the browser.
 */
function petcare_ai_config(){
    return [
        'api_key' => getenv('PETCARE_OPENAI_API_KEY') ?: (getenv('OPENAI_API_KEY') ?: ''),
        'model' => getenv('PETCARE_AI_MODEL') ?: 'gpt-5.6-luna',
        'reasoning' => getenv('PETCARE_AI_REASONING') ?: 'medium',
        'web_search' => true,
        'timeout' => 45,
    ];
}
