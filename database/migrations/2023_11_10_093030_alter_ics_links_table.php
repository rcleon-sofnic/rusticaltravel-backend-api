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
        try {
            DB::statement("
                ALTER TABLE `ohdi9_avz_properties_ics_links`
                ADD COLUMN `updated_at` DATETIME NULL AFTER `enabled`;
            ");
        } catch (\Exception $e) {
            // do nothing
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
