<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAsuntoEnAndCuerpoEnToOhdi9AvzOwnersMasiveMails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ohdi9_avz_owners_masive_mails', function (Blueprint $table) {
            $table->text('asunto_en')->nullable()->after('asunto');
            $table->text('cuerpo_en')->nullable()->after('cuerpo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ohdi9_avz_owners_masive_mails', function (Blueprint $table) {
            $table->dropColumn('asunto_en');
            $table->dropColumn('cuerpo_en');
        });
    }
}
