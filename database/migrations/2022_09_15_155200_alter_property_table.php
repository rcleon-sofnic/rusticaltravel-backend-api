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

        ALTER TABLE `ohdi9_avz_properties`
            DROP COLUMN `booking_information`,
            CHANGE COLUMN `security_deposit_cash` `security_deposit_cash` VARCHAR(255) NOT NULL,
            ADD COLUMN `security_deposit_cash_other` MEDIUMTEXT NOT NULL AFTER `security_deposit_cash`,
            ADD COLUMN `gc_colaborator` VARCHAR(50) NOT NULL AFTER `enable_synchronization`,
            ADD COLUMN `gc_entity` VARCHAR(50) NOT NULL AFTER `gc_colaborator`,
            ADD COLUMN `gc_tourism_record_status` TINYINT NOT NULL AFTER `gc_entity`,
            ADD COLUMN `gc_tourism_record` VARCHAR(50) NOT NULL AFTER `gc_tourism_record_status`,
            ADD COLUMN `gc_collaboration_type` MEDIUMTEXT NOT NULL AFTER `gc_tourism_record`,
            ADD COLUMN `gc_availavility_communication` VARCHAR(50) NOT NULL AFTER `gc_collaboration_type`,
            ADD COLUMN `gc_restrictions_on_persons` MEDIUMTEXT NOT NULL AFTER `gc_availavility_communication`,
            ADD COLUMN `gc_restrictions_on_pool` MEDIUMTEXT NOT NULL AFTER `gc_restrictions_on_persons`,
            ADD COLUMN `gc_restrictions_on_events` TINYINT NULL AFTER `gc_restrictions_on_pool`,
            ADD COLUMN `gc_short_booking_conditions` MEDIUMTEXT NOT NULL AFTER `gc_restrictions_on_events`,
            ADD COLUMN `gc_long_booking_conditions` MEDIUMTEXT NOT NULL AFTER `gc_short_booking_conditions`,
            ADD COLUMN `gc_cancellation_policy_owner` MEDIUMTEXT NOT NULL AFTER `gc_long_booking_conditions`,
            ADD COLUMN `gc_check_in_out` MEDIUMTEXT NOT NULL AFTER `gc_cancellation_policy_owner`,
            ADD COLUMN `gc_pet_policy` MEDIUMTEXT NOT NULL AFTER `gc_check_in_out`,
            ADD COLUMN `gc_special_clauses` MEDIUMTEXT NOT NULL AFTER `gc_pet_policy`,
            ADD COLUMN `gc_cancellation_policy_owner_type` VARCHAR(50) NOT NULL AFTER `gc_special_clauses`,
            ADD COLUMN `gc_cancellation_policy_owner_special` TEXT NOT NULL AFTER `gc_cancellation_policy_owner_type`;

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
            ADD COLUMN `booking_information` VARCHAR(2048) NOT NULL AFTER `pool`,
            CHANGE COLUMN `security_deposit_cash` `security_deposit_cash` TINYINT NOT NULL,
            DROP COLUMN `security_deposit_cash_other`,
            DROP COLUMN `gc_colaborator`,
            DROP COLUMN `gc_entity`,
            DROP COLUMN `gc_tourism_record_status`,
            DROP COLUMN `gc_tourism_record`,
            DROP COLUMN `gc_collaboration_type`,
            DROP COLUMN `gc_availavility_communication`,
            DROP COLUMN `gc_restrictions_on_persons`,
            DROP COLUMN `gc_restrictions_on_pool`,
            DROP COLUMN `gc_restrictions_on_events`,
            DROP COLUMN `gc_short_booking_conditions`,
            DROP COLUMN `gc_long_booking_conditions`,
            DROP COLUMN `gc_cancellation_policy_owner`,
            DROP COLUMN `gc_check_in_out`,
            DROP COLUMN `gc_pet_policy`,
            DROP COLUMN `gc_special_clauses`,
            DROP COLUMN `gc_cancellation_policy_owner_type`,
            DROP COLUMN `gc_cancellation_policy_owner_special`;
        ");
    }
};
