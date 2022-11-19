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
            CREATE OR REPLACE view precios
            AS
              SELECT priceInfo.id_propiedad,
                     Year(priceInfo.fecha_ini) AS year,
                     price.`descripcion`,
                     price.`descripcion_lnges`,
                     price.`changeover_day`,
                     price.`changeover_day_lnges`,
                     price.`accomodation_options` as accommodation_options,
                     price.`accomodation_options_lnges` as accommodation_options_lnges,
                     price.base,
                     price.base_operation,
                     price.base_cantidad,
                     price.com1,
                     price.com1_cantidad,
                     priceInfo.fecha_ini,
                     priceInfo.fecha_fin,
                     priceInfo.personas_hasta,
                     priceInfo.texto_personas,
                     priceInfo.texto_personas_lnges,
                     priceInfo.cost_price,
                     priceInfo.margin,
                     priceInfo.sell_price,
                     priceInfo.com1_cantidad as com1_price,
                     priceInfo.tipo
              FROM   ohdi9_avz_properties_precios_new AS priceInfo
                     LEFT JOIN ohdi9_avz_properties_precios_info_anexo AS price
                            ON price.idpropiedad = priceInfo.id_propiedad
                               AND price.year = Year(priceInfo.fecha_ini)
              ORDER  BY priceInfo.id_propiedad ASC,
                        Field(priceInfo.tipo, 'precio', 'oferta'),
                        priceInfo.personas_hasta ASC,
                        priceInfo.fecha_ini ASC;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP VIEW IF EXISTS precios");
    }
};
