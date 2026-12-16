<?php

namespace App\Catalogo\Infraestrutura;

use App\Catalogo\Dominio\Eventos;
use App\Catalogo\Dominio\Evento;
use App\Catalogo\Dominio\Sessao;

class EventosEmMemoria implements Eventos
{
    public function listar(): array
    {
        return [
            new Evento(
                1,
                'Rock in Rio',
                'Festival de música'
            ),
            new Evento(
                2,
                'Expo Acreúna',
                'Exposição agropecuária'
            ),
            new Evento(
                3,
                'Festival de Goiânia',
                'Festival musical'
            )
        ];
    }

    public function buscarPorId(int $id): ?Evento
    {
        foreach ($this->listar() as $evento) {
            if ($evento->id === $id) {
                return $evento;
            }
        }

        return null;
    }

    public function buscarSessaoPorId(int $id): ?Sessao
    {
        return null;
    }
}
