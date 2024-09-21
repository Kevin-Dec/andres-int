<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddCommentTypeFecAsignacionFirmas extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::table('ASIGNACION_FIRMAS_GOOGLE', function (Blueprint $table) {
            $table->integer('TIPO_FIRMA', false, true)->nullable()->length(2);
            $table->string('COMENTARIO_FIRMA', 500)->nullable();
        });

        DB::table('ASIGNACION_FIRMAS_GOOGLE')->update(['TIPO_FIRMA' => 1]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */

    public function down() {
        Schema::table('ASIGNACION_FIRMAS_GOOGLE', function (Blueprint $table) {
            $table->dropColumn('TIPO_FIRMA');
            $table->dropColumn('COMENTARIO_FIRMA');
        });
    }
}
