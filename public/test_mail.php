<?php

require_once __DIR__ . '/../app/mail.php';

sendMail(
    'tonemail@gmail.com',
    'Test Kanbanio',
    '<h1>Ça marche 🎉</h1><p>Ton système de mail fonctionne.</p>'
);

echo "Mail envoyé (ou erreur silencieuse)";