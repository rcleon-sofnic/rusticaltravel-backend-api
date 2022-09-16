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
              ADD `long_booking_conditions` TEXT NOT NULL after `year`;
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
              DROP COLUMN `long_booking_conditions`;
        ");
    }
};
