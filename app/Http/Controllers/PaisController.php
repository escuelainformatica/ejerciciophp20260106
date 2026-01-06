<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pais;
use App\Models\Ciudad;
use Illuminate\Support\Facades\DB;

class PaisController extends Controller
{
    public function mostrar() {
        $resultado=Pais::with("ciudades")->find(1); // Eloquent

        return $resultado;
    }
    public function mostrar2() {
        $resultado=Ciudad::with("pais")->find(1); // Eloquent

        return $resultado;
    }
    public function mostrar3() {
        $users = DB::table('ciudades')
            ->join('paises', 'ciudades.paises', '=', 'paises.idpais')
            ->select('ciudades.nombre','paises.nombre as nombrepais')
            ->get();
        return $users;
    }
}
