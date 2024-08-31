<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


class AddActivoSolicitudFirma extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::table('SOLICITUD_FIRMA_GOOGLE', function (Blueprint $table) {
            $table->integer('ACTIVO')->default(1);
        });

        DB::table('SOLICITUD_FIRMA_GOOGLE')->update(['ACTIVO' => 1]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::table('SOLICITUD_FIRMA_GOOGLE', function (Blueprint $table) {
            $table->dropColumn('ACTIVO');
        });

    }

}
