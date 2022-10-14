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
            -- save current setting of sql_mode
            SET @old_sql_mode := @@sql_mode ;

            -- derive a new value by removing NO_ZERO_DATE and NO_ZERO_IN_DATE
            SET @new_sql_mode := @old_sql_mode ;
            SET @new_sql_mode := TRIM(BOTH ',' FROM REPLACE(CONCAT(',',@new_sql_mode,','),',NO_ZERO_DATE,'  ,','));
            SET @new_sql_mode := TRIM(BOTH ',' FROM REPLACE(CONCAT(',',@new_sql_mode,','),',NO_ZERO_IN_DATE,',','));
            SET @@sql_mode := @new_sql_mode ;
            ALTER TABLE ohdi9_avz_properties
                DROP `gc_cancellation_policy_owner_special`;

            ALTER TABLE `ohdi9_avz_properties`
              ADD `gc_cancellation_policy_owner_special` TEXT;
            SET @@sql_mode := @old_sql_mode ;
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
