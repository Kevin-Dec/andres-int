<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('documentos_varios', function (Blueprint $table) {
            // Añade el nuevo campo de tipo integer
            // Lo colocamos después de la clave primaria 'DOCVAR_ID' para mantener el orden
            // ->nullable() es importante si la tabla ya tiene datos, para evitar errores.
            $table->integer('DOCU_ID')->nullable()->after('DOCVAR_ID');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('documentos_varios', function (Blueprint $table) {
            // Esto permite revertir la migración si es necesario
            $table->dropColumn('DOCU_ID');
        });
    }
};