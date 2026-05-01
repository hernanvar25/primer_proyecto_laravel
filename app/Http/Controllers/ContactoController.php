<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function procesar(Request $request)
    {
        // Se Captura los datos enviados desde el formulario
        $nombre = $request->input('nombre');
        $email = $request->input('email');
        $mensaje = $request->input('mensaje');

        // Retornamos la vista "exito" pasandole el nombre y el email del usuario
        return view('exito', [
            'nombre' => $nombre,
            'email' => $email
        ]);
    }
}