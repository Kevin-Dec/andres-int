<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google_Client;
use Google_Service_Calendar;

class GoogleSetupController extends Controller
{
    public function redirectToGoogle()
    {
        $client = new Google_Client();
        // Carga tus datos del .env (que coinciden con el JSON que me mostraste)
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect_uri'));
        
        $client->addScope(Google_Service_Calendar::CALENDAR);
        $client->setAccessType('offline'); // Vital para que funcione siempre
        $client->setPrompt('select_account consent');

        return redirect($client->createAuthUrl());
    }

    public function handleCallback(Request $request)
    {
        $client = new Google_Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect_uri'));

        if ($request->has('code')) {
            // AQUÍ OCURRE LA MAGIA: Intercambiamos código por TOKEN
            $accessToken = $client->fetchAccessTokenWithAuthCode($request->code);
            
            // Verificamos si hubo error
            if (array_key_exists('error', $accessToken)) {
                return "Error al obtener token: " . json_encode($accessToken);
            }

            // Creamos la carpeta si no existe
            if (!file_exists(storage_path('app/google-calendar'))) {
                mkdir(storage_path('app/google-calendar'), 0755, true);
            }

            // GUARDAMOS EL ARCHIVO AUTOMÁTICAMENTE
            $path = storage_path('app/google-calendar/oauth-token.json');
            file_put_contents($path, json_encode($accessToken));

            return "¡ÉXITO! Token generado y guardado en: $path. <br> Ahora ya puedes borrar este Controlador y las rutas temporales.";
        }

        return "Error: No se recibió código de Google.";
    }
}