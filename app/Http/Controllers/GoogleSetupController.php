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
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect_uri'));
        $client->addScope(Google_Service_Calendar::CALENDAR);
        
        // IMPORTANTE: access_type offline para obtener el refresh_token
        $client->setAccessType('offline'); 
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
            // Intercambiar el código por un token
            $accessToken = $client->fetchAccessTokenWithAuthCode($request->code);
            
            // Guardar el token en un archivo JSON en storage
            // Asegúrate de crear la carpeta: storage/app/google-calendar
            $path = storage_path('app/google-calendar/oauth-token.json');
            file_put_contents($path, json_encode($accessToken));

            return "¡Conectado! Token guardado en: $path. Ya puedes usar el sistema DSH.";
        }

        return "Error: No se recibió código.";
    }
}