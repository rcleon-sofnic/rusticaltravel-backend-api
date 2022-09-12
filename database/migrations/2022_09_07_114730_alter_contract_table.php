<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            ALTER TABLE `ohdi9_avz_contracts`
              ADD `accommodation_options` TEXT NOT NULL after `year`,
              ADD `accommodation_options_lnges` TEXT NOT NULL after `accommodation_options`;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("
        ALTER TABLE `ohdi9_avz_contracts`
              DROP COLUMN `accommodation_options`,
              DROP COLUMN `accommodation_options_lnges`;
        ");
    }
};
