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

        DB::statement("-- save current setting of sql_mode
            SET @old_sql_mode := @@sql_mode ;

            -- derive a new value by removing NO_ZERO_DATE and NO_ZERO_IN_DATE
            SET @new_sql_mode := @old_sql_mode ;
            SET @new_sql_mode := TRIM(BOTH ',' FROM REPLACE(CONCAT(',',@new_sql_mode,','),',NO_ZERO_DATE,'  ,','));
            SET @new_sql_mode := TRIM(BOTH ',' FROM REPLACE(CONCAT(',',@new_sql_mode,','),',NO_ZERO_IN_DATE,',','));
            SET @@sql_mode := @new_sql_mode ;

            UPDATE `ohdi9_avz_properties` SET gc_pet_policy='0';

            ALTER TABLE `ohdi9_avz_properties`
            CHANGE COLUMN `gc_pet_policy` `gc_pet_policy` TINYINT NOT NULL DEFAULT 0,
            ADD COLUMN `gc_pet_policy_info` MEDIUMTEXT NULL AFTER `gc_pet_policy`,
            DROP COLUMN `gc_long_booking_conditions`,
            DROP COLUMN `gc_short_booking_conditions`,
            CHANGE COLUMN `gc_collaboration_type` `gc_collaboration_type` MEDIUMTEXT NULL,
            CHANGE COLUMN `gc_restrictions_on_persons` `gc_restrictions_on_persons` MEDIUMTEXT NULL,
            CHANGE COLUMN `gc_restrictions_on_pool` `gc_restrictions_on_pool` MEDIUMTEXT NULL,
            CHANGE COLUMN `gc_check_in_out` `gc_check_in_out` MEDIUMTEXT NULL,
            CHANGE COLUMN `gc_special_clauses` `gc_special_clauses` MEDIUMTEXT NULL ;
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
        DB::statement("ALTER TABLE `ohdi9_avz_properties`
            CHANGE COLUMN `gc_pet_policy` `gc_pet_policy` MEDIUMTEXT NOT NULL,
            DROP COLUMN `gc_pet_policy_info`;
        ");
    }
};
