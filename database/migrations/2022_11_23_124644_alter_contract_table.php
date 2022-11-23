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
                ADD `signed_at` datetime NULL,
                ADD `remote_id` varchar(24) NULL;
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
            DROP COLUMN `signed_at`,
            DROP COLUMN `remote_ip`;
        ");
    }
};
