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
            ALTER TABLE `ohdi9_avz_users`
                ADD `communication_language` varchar(2)  NOT NULL,
                ADD `docid_type` varchar(30) NOT NULL,
                ADD `docid_value` varchar(30)  NOT NULL,
                ADD `address` text  NOT NULL,
                ADD `company` tinyint(4) NOT NULL,
                ADD `company_name` varchar(100)  NOT NULL,
                ADD `company_docid_type` varchar(30)  NOT NULL,
                ADD `company_address` text  NOT NULL,
                ADD `company_docid_value` varchar(30)  NOT NULL;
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
        ALTER TABLE `ohdi9_avz_users`
            DROP COLUMN `communication_language`,
            DROP COLUMN `docid_type`,
            DROP COLUMN `docid_value`,
            DROP COLUMN `address`,
            DROP COLUMN `company`,
            DROP COLUMN `company_name`,
            DROP COLUMN `company_docid_type`,
            DROP COLUMN `company_address`,
            DROP COLUMN `company_docid_value`;
        ");
    }
};
