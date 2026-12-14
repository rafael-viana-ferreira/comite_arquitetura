<?php

namespace App\Catalogo\Infraestrutura;

use App\Catalogo\Dominio\Eventos;

class EventosEmMemoria
{
    public function listar(): array
    {
        return [
            new Eventos(
                1,
                'Rock in Rio',
                'Festival de música'
            ),
            new Eventos(
                2,
                'Expo Acreúna',
                'Exposição agropecuária'
            ),
            new Eventos(
                3,
                'Festival de Goiânia',
                'Festival musical'
            )
        ];
    }
}