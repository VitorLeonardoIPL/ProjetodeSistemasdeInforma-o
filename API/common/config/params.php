<?php

declare(strict_types=1);

return [
    'adminEmail' => 'admin@example.com',
    'supportEmail' => 'support@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
    'user.passwordResetTokenExpire' => 3600,
    'user.passwordMinLength' => 8,
    //Mosquitto (messaging, UC de SIS); no servidor de producao pode ter user e password no params-local.php
    'mosquitto.server' => '127.0.0.1',
    'mosquitto.port' => 1883,
    'mosquitto.username' => '',
    'mosquitto.password' => '',
];
