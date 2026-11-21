<?php

namespace App\Http\Controllers\Registro;

use Illuminate\Routing\Controller;

class PaginaController extends Controller
{
    public function politicaPrivacidad()
    {
        return view('politica.index');
    }

    public function terminosCondiciones()
    {
        return view('terminos.index');
    }
}
