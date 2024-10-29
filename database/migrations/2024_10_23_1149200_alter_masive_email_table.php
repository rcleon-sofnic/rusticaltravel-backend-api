<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ohdi9_avz_owners_masive_mails', function (Blueprint $table) {
            $table->string('selected_filters', 1024)->nullable();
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
            $table->dropColumn('selected_filters');
        });
    }
};
