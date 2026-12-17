<?php

declare(strict_types=1);

return [
    'adminEmail' => 'admin@example.com',
    //o endereco do backend (onde ficam as fotos das viaturas) calcula-se sozinho em viatura::urlFoto()
    //so se for preciso forcar outro, mete-se 'backendUrl' => '...' no params-local.php (que nao vai para o git)
];
