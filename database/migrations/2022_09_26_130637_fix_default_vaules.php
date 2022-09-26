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
            ALTER TABLE ohdi9_avz_contracts
                DROP `accommodation_options`,
                DROP `accommodation_options_lnges`,
                DROP `changeover_day`,
                DROP `changeover_day_lnges`,
                DROP `collaboration_type`,
                DROP `mandatory_additional_costs`,
                DROP `short_booking_conditions`,
                DROP `long_booking_conditions`,
                DROP `published`;

            ALTER TABLE `ohdi9_avz_contracts`
              ADD `accommodation_options` TEXT after `year`,
              ADD `accommodation_options_lnges` TEXT after `accommodation_options` ,
              ADD `changeover_day` TEXT after `year`,
              ADD `changeover_day_lnges` TEXT after `changeover_day`,
              ADD `collaboration_type` TEXT after `year`,
              ADD `mandatory_additional_costs` TEXT,
              ADD `short_booking_conditions` TEXT,
              ADD `long_booking_conditions`  TEXT,
              ADD `published` TINYINT DEFAULT 0;



");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       //
    }
};
