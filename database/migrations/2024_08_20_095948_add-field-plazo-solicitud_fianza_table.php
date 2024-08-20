<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldPlazoSolicitudFianzaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::table('solicitud_fianza', function (Blueprint $table) {
            $table->integer('SOLF_PLAZO_DOC', false, true)->nullable()->length(10);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::table('solicitud_fianza', function (Blueprint $table) {
            $table->dropColumn('SOLF_PLAZO_DOC');
        });
    }
}
