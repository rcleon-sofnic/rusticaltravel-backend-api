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
            ALTER TABLE `ohdi9_avz_contracts`
              ADD `mandatory_additional_costs` TEXT NOT NULL;
            ALTER TABLE `ohdi9_avz_templates_subtemplates`
              ADD `descripcion_lgnes` TEXT NOT NULL after `descripcion`;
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
            ALTER TABLE `ohdi9_avz_contracts`
                DROP COLUMN `mandatory_additional_costs`;
            ALTER TABLE `ohdi9_avz_templates_subtemplates`
                DROP COLUMN`descripcion_lgnes`;
        ");

    }
};
