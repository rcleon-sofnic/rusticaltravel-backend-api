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
            if ($conditions ) {
                $isAlreadyProcessed = is_array($conditions) && isset($conditions[0]) && is_array($conditions[0]);
                if ($isAlreadyProcessed) {
                    return;
                }
                if (isset($conditions['reduction']) && $conditions['reduction'] == '0'){
                    return;
                }
                $conditions['fecha_inicio'] = "{$contract->year}-01-01";
                $conditions['fecha_fin'] = "{$contract->year}-12-31";
                $newConditions = [$conditions];
                DB::table('ohdi9_avz_contracts')
                    ->where('id', $contract->id)
                    ->update(['long_booking_conditions' => json_encode($newConditions)]);
            }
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
