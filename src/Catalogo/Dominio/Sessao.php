<?php

namespace App\Catalogo\Dominio;

use DateTimeImmutable;

class Sessao
{
    public int $id;
    public int $eventoId;
    public DateTimeImmutable $data;
    public StatusDaSessao $status;
    public Local $local;
    public array $setores;

    public function __construct(
        int $id,
        int $eventoId,
        DateTimeImmutable $data,
        StatusDaSessao $status,
        Local $local,
        array $setores
    ) {
        $this->id = $id;
        $this->eventoId = $eventoId;
        $this->data = $data;
        $this->status = $status;
        $this->local = $local;
        $this->setores = $setores;
    }
}
