<?php

return [
    // Roles whose comments and replies are published without moderation.
    // Add 'author' here if authors should be trusted too.
    'trusted_roles' => ['admin', 'editor'],

    // The same person posting the same text in the same place again within this many seconds is rejected.
    'duplicate_window' => 60,
];
