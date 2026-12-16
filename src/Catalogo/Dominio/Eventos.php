<?php

namespace App\Catalogo\Dominio;

interface Eventos
{
    public function listar(): array;

    public function buscarPorId(int $id): ?Evento;

    public function buscarSessaoPorId(int $id): ?Sessao;
}
