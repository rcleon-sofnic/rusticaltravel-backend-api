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
              ADD `changeover_day` TEXT NOT NULL after `year`,
              ADD `changeover_day_lnges` TEXT NOT NULL after `changeover_day`;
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
              DROP COLUMN `changeover_day`,
              DROP COLUMN `changeover_day_lnges`;
        ");
    }
};
