<?php

return [
    /*
     * Configuración del Proyecto en Google Cloud
     */
    'project_id' => env('GCP_PROJECT_ID'),
    'location'   => env('GCP_LOCATION', 'us-central1'),

    /*
     * Perfil de Autenticación mediante Cuenta de Servicio (Service Account)
     */
    'service_account' => [
        /*
         * Ruta al archivo JSON que contiene las credenciales de GCP.
         * Asegúrate de que este archivo exista en storage/app/gcp/
         */
        'credentials_json' => storage_path('app/ia-dsh/credentials.json'),
    ],
];