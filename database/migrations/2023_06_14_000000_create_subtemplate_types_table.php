<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
            CREATE TABLE IF NOT EXISTS  ohdi9_avz_subtemplate_types
            (
                `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `tipo`        VARCHAR(50) NOT NULL,
                `active`      TINYINT NOT NULL DEFAULT 1,
                `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`)
            );"
        );

        DB::statement("DELETE FROM `ohdi9_avz_subtemplate_types`
            WHERE id BETWEEN 1 AND 9;
        ");
        DB::statement("
            INSERT INTO `ohdi9_avz_subtemplate_types` (`id`, `tipo`) VALUES (1, 'bookingnotes');
            INSERT INTO `ohdi9_avz_subtemplate_types` (`id`, `tipo`) VALUES (2, 'arrivalinfo');
            INSERT INTO `ohdi9_avz_subtemplate_types` (`id`, `tipo`) VALUES (3, 'changeoverdays');
            INSERT INTO `ohdi9_avz_subtemplate_types` (`id`, `tipo`) VALUES (4, 'nightrestrictionsdates');
            INSERT INTO `ohdi9_avz_subtemplate_types` (`id`, `tipo`) VALUES (5, 'nightrestrictions');
            INSERT INTO `ohdi9_avz_subtemplate_types` (`id`, `tipo`) VALUES (6, 'notasfijasvisibles');
            INSERT INTO `ohdi9_avz_subtemplate_types` (`id`, `tipo`) VALUES (7, 'accomodationoptions');
            INSERT INTO `ohdi9_avz_subtemplate_types` (`id`, `tipo`) VALUES (8, 'liaison_instructions_destination');
            INSERT INTO `ohdi9_avz_subtemplate_types` (`id`, `tipo`) VALUES (9, 'liaison_instructions_what_to_do');
        ");

        try {
            DB::statement("ALTER TABLE `ohdi9_avz_templates_subtemplates`
            ADD COLUMN `id_tipo` INT NOT NULL AFTER `ordering`;
        ");
        }catch(Exception $e) {
            //if exists -> continue
        }

        DB::statement("UPDATE ohdi9_avz_templates_subtemplates s
            SET id_tipo = (SELECT id FROM ohdi9_avz_subtemplate_types st
            WHERE st.tipo = s.tipo);
        ");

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
