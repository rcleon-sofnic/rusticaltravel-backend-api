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

        $query = "
            -- save current setting of sql_mode
            SET @old_sql_mode := @@sql_mode ;

            -- derive a new value by removing NO_ZERO_DATE and NO_ZERO_IN_DATE
            SET @new_sql_mode := @old_sql_mode ;
            SET @new_sql_mode := TRIM(BOTH ',' FROM REPLACE(CONCAT(',',@new_sql_mode,','),',NO_ZERO_DATE,'  ,','));
            SET @new_sql_mode := TRIM(BOTH ',' FROM REPLACE(CONCAT(',',@new_sql_mode,','),',NO_ZERO_IN_DATE,',','));
            SET @@sql_mode := @new_sql_mode ;

            ALTER TABLE `ohdi9_avz_properties`
              ADD `gc_cancellation_policy_owner_type` VARCHAR(50) NOT NULL,
              ADD `gc_cancellation_policy_owner_special` TEXT NOT NULL;

            SET @@sql_mode := @old_sql_mode ;
        ";

        DB::statement($query);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("
        ALTER TABLE `ohdi9_avz_properties`
              DROP COLUMN `gc_cancellation_policy_owner_type`,
              DROP COLUMN `gc_cancellation_policy_owner_special`;
        ");
    }
};
