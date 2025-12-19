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
        Schema::table('SOLICITUD_FIRMA_GOOGLE', function (Blueprint $table) {
            // Añade la nueva columna 'DOCU_ID' de tipo integer.
            // La hacemos nullable() para evitar errores si la tabla ya tiene datos.
            // Usamos after() para colocarla después de la clave primaria.
            $table->integer('DOCU_ID')->nullable()->after('ID_SOLICITUD_FIRMA');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('SOLICITUD_FIRMA_GOOGLE', function (Blueprint $table) {
            // Código para revertir la migración (eliminar la columna).
            $table->dropColumn('DOCU_ID');
        });
    }
};