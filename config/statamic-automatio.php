<?php

return [

    // An API key of your Automatio account, with agent runs switched on:
    // https://automatio.ai/integrations?tab=api-keys
    'key' => env('AUTOMATIO_API_KEY'),

    // The handle of the collection in which drafts are saved. Without it, answers can only be copied.
    'collection' => env('AUTOMATIO_COLLECTION'),

    // The field that takes the article: Bard, Markdown or a text field
    'field' => env('AUTOMATIO_FIELD', 'content'),

];
