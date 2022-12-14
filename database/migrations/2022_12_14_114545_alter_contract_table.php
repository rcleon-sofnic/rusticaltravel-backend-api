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
                ADD `contract_file_path` varchar(200) NULL;
        ");
        DB::statement("
        ALTER TABLE `ohdi9_avz_contract_history`
            DROP COLUMN `contract_file_path`;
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
            DROP COLUMN `contract_file_path`;
        ");
    }
};
