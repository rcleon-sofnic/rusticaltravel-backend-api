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
            ALTER TABLE ohdi9_avz_templates_subtemplates
                DROP `descripcion_lgnes`;

            ALTER TABLE `ohdi9_avz_templates_subtemplates`
              ADD `descripcion_lnges` TEXT after `descripcion`;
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
