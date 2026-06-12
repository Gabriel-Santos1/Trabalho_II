<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('index');
    }

    public function teste()
    {
        try {
            $db = db_connect();
            $db->initialize();

            if ($db->connID) {
                return "Conexão com o banco realizada com sucesso!";
            }
            
        } catch (\Throwable $e) {
            echo "Erro ao conectar ao banco de dados: " . $e->getMessage();
        }
        return "";
    }

}
