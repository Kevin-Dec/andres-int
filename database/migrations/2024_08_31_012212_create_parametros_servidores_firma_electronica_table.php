<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('parametros_servidores_firma_electronica', function (Blueprint $table) {
            $table->bigIncrements('id_parametro');
            $table->string('url_signbox', 250)->nullable();
            $table->string('url_webhook', 250)->nullable();
            $table->integer('activo')->nullable();
            $table->string('descripcion', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parametros_servidores_firma_electronica');
    }
};
