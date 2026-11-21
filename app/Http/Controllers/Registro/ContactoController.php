<?php

namespace App\Http\Controllers\Registro;

use App\Notifications\Contacto;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Validator;

// Controlador para gestionar los contactos de los usuarios
class ContactoController extends Controller
{
    public function index()
    {
        return view('contacto.index');
    }

    public function enviar(Request $request)
    {
        // Validación
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|max:255',
            'mensaje' => 'required|string|max:2000',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres.',

            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debes proporcionar un correo electrónico válido.',
            'email.max' => 'El correo electrónico no puede tener más de 255 caracteres.',

            'mensaje.required' => 'El mensaje es obligatorio.',
            'mensaje.string' => 'El mensaje debe ser una cadena de texto.',
            'mensaje.max' => 'El mensaje no puede tener más de 2000 caracteres.',
        ]);

        // Si hay errores de validación, redirigir con los errores
        if ($validator->fails()) {
            return redirect()->route('contacto.formulario')
                ->withErrors($validator)
                ->withInput();
        }

        // Obtener los valores de nombre, email y mensaje
        $nombre = $request->input('nombre');
        $mensaje = $request->input('mensaje');

        // Crear la notificación para enviar al correo del usuario
        $notificacion = new Contacto($mensaje, $nombre);

        // Enviar la notificación al correo proporcionado
        \Notification::route('mail', $request->input('email'))->notify($notificacion);

        // Retorno de éxito
        return redirect()->route('contacto.formulario')->with('success', 'Tu mensaje ha sido enviado con éxito.');
    }
}
