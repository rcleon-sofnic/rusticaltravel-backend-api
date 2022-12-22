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
            ALTER TABLE `ohdi9_avz_contract_history`
            ADD COLUMN `contract_id` INT NULL AFTER `property_id`,
            ADD COLUMN `year` INT NULL AFTER `contract_id`;
        ");

        DB::statement("
            UPDATE `ohdi9_avz_contract_history`
            SET `contract_id` = substr(content,7, LOCATE(',',content)-7);
        ");

        DB::statement("
            update `ohdi9_avz_contract_history` ch
            SET `year` = (SELECT year FROM `ohdi9_avz_contracts` c WHERE c.id = ch.contract_id);
        ");

        DB::statement("
            ALTER TABLE `ohdi9_avz_contract_history`
            CHANGE COLUMN `contract_id` `contract_id` INT NOT NULL,
            CHANGE COLUMN `year` `year` INT NOT NULL;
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
        ALTER TABLE `ohdi9_avz_contract_history`
            DROP COLUMN `contract_id`,
            DROP COLUMN `year`;
        ");
    }
};
