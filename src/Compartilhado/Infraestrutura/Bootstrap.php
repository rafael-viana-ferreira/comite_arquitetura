<?php 

namespace App\Compartilhado\Infraestrutura;



use App\Compartilhado\Infraestrutura\Response;
use App\Compartilhado\Infraestrutura\Roteador;

class Bootstrap {

    public static function contructor () 
    {
        $requisicoesUrl = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $respostaServidor = new Roteador();
        $retornoServidor = $respostaServidor->dispatch($requisicoesUrl);
    }

}