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
        DB::table('ohdi9_avz_contracts')->get()->each(function ($contract) {
            $conditions = $contract->long_booking_conditions ? json_decode($contract->long_booking_conditions, true) : null;
            if (!$conditions) {
                return;
            }

            $isAlreadyProcessed = is_array($conditions) && isset($conditions[0]) && is_array($conditions[0]);
            if ($isAlreadyProcessed) {
                return;
            }
            if (isset($conditions['reduction']) && $conditions['reduction'] == '0'){
                $conditions['reduction'] = false;
                DB::table('ohdi9_avz_contracts')
                    ->where('id', $contract->id)
                    ->update(['long_booking_conditions' => json_encode($conditions)]);
                return;
            }
            $newConditions['reduction'] = true;
            unset($conditions['reduction']);
            $details = $conditions;
            if (isset($details['notes'])){
                $details['notes'] = strip_tags($details['notes']);
            }
            $details['dateRange']['from'] = "{$contract->year}-01-01";
            $details['dateRange']['to'] = "{$contract->year}-12-31";
            $newConditions['details'] = [$details];
            DB::table('ohdi9_avz_contracts')
                ->where('id', $contract->id)
                ->update(['long_booking_conditions' => json_encode($newConditions)]);

        });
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
