<?php 

namespace App\Compartilhado\Infraestrutura;

require_once __DIR__ . '/catalogoServicos.php';

use App\Compartilhado\Infraestrutura\Roteador;
use App\Compartilhado\Infraestrutura\Rotas;

class Bootstrap {

    public static function contructor () 
    {
        Roteador::dispatch(Rotas::routes());
    }

}