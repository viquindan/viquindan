<?php

return [
    'claudeApiKey' => getenv('CLAUDE_API_KEY') ?: 'your-claude-api-key-here',
    'claudeApiUrl' => 'https://api.anthropic.com/v1/messages',
];
