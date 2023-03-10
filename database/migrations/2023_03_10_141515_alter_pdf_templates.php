<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        UPDATE `ohdi9_avz_templates` SET
        `cuerpo`='<h3>4. Amount payable to property owner per booking</h3>\r\n\r\n<h5>Stays of 7 nights or over</h5>\r\n{{#PRECIOS_COMISIONABLES}}\r\n<p>The panel below shows the prices payable by RT to the property owner for a traditional stay of one week (7 nights). The agreed commission is already applied and deducted.</p>\r\n{{PROPERTY_NAME}}\r\n<p>{{PRICE_YEAR_DESCRIPTION}}</p>\r\n{{WEEK_PRICES_TABLES}}\r\n{{/PRECIOS_COMISIONABLES}}\r\n\r\n{{#PRECIOS_NO_COMISIONABLES}}\r\n<p>The panel below shows the prices payable by RT to the property owner for a traditional stay of one week (7 nights). It also shows prices per night for each range of dates.</p>\r\n{{PROPERTY_NAME}}\r\n<p>{{PRICE_YEAR_DESCRIPTION}}</p>\r\n{{WEEK_PRICES_TABLES}}\r\n{{/PRECIOS_NO_COMISIONABLES}}\r\n\r\n<h5>Accomodation options</h5>\r\n{{#ACCOMMODATION_OPTIONS_NO_INFORMADO}}\r\n<p>There are no different accommodation options. All rooms and beds must be prepared as published by default on RT site and regardless of the number of guests and fluctuation on prices, so the full accommodation must be available for customers.</p>\r\n{{/ACCOMMODATION_OPTIONS_NO_INFORMADO}}\r\n{{ACCOMMODATION_OPTIONS}}\r\n\r\n<h5>Stays of 4, 5 or 6 nights</h5>\r\n{{#SHORT_BOOKINGS_COMUNICATION}}\r\n<p>The panel below shows the prices payable per night by RT to the property owner for stays under 7 nights.</p>\r\n{{/SHORT_BOOKINGS_COMUNICATION}}\r\n\r\n{{NIGHT_PRICES_TABLES}}\r\n\r\n<h5>Price reductions for stays over 7 nights</h5>\r\n{{#LONG_BOOKING_CONDITIONS_NO_REDUCTION_COMUNICATION}}\r\n<p>There are currently no price reductions available for longer stays.</p>\r\n{{/LONG_BOOKING_CONDITIONS_NO_REDUCTION_COMUNICATION}}\r\n\r\n{{#LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION}}\r\n<p>For the range of dates outlined in this point and for stays of {{NUMERO_NOCHES_CON_REDUCCION_PRECIO}} and over, RT will apply a {{PORCENTAJE_DESCUENTO_ESTANCIAS_LARGAS}}% reduction to the prices payable to the property owner for stays of 7 nights.</p>\r\n{{/LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION}}\r\n\r\n<h5>Additional obligatory costs for customers</h5>\r\n{{#CUSTOMER_NO_ADITIONAL_COSTS_COMUNICATION}}\r\n<p>There are no additional obligatory costs associated to the rental of the property referred in this contract (some examples: touristic taxes, power supplies, advertised facilities, towels, bed linen, final cleaning etc.)</p>\r\n{{/CUSTOMER_NO_ADITIONAL_COSTS_COMUNICATION}}\r\n\r\n{{CUSTOMER_ADITIONAL_COSTS}}{{#CUSTOMER_OPTIONAL_COSTS_COMUNICATION}}\n<h5>Additional optional costs for customers</h5>\n{{CUSTOMER_OPTIONAL_COSTS}}\n{{/CUSTOMER_OPTIONAL_COSTS_COMUNICATION}}',
        `cuerpo_lnges`='<h3>4. Importes a percibir el propietario</h3>\r\n<h5>7 noches o más</h5>\r\n{{#PRECIOS_COMISIONABLES}}\r\n<p>Ejemplo para una estancia tradicional de semana (7 noches), desglosando precio por noche e indicando la comisión ya aplicada por rango de fechas. Estos son los precios que percibe el propietario para una estancia de 7 noches en los rangos de fechas descritos.</p>\r\n{{PROPERTY_NAME}}\r\n<p>{{PRICE_YEAR_DESCRIPTION}}</p>\r\n{{WEEK_PRICES_TABLES}}\r\n{{/PRECIOS_COMISIONABLES}}\r\n\r\n{{#PRECIOS_NO_COMISIONABLES}}\r\n<p>Ejemplo para una estancia tradicional de 7 noches, desglosando precio por noche. Estos son los precios que percibe el propietario para una estancia de 7 noches en en los rangos de fechas descritos.</p>\r\n{{PROPERTY_NAME}}\r\n<p>{{PRICE_YEAR_DESCRIPTION}}</p>\r\n{{WEEK_PRICES_TABLES}}\r\n{{/PRECIOS_NO_COMISIONABLES}}\r\n\r\n<h5>Modalidades de alojamiento</h5>\r\n{{#ACCOMMODATION_OPTIONS_NO_INFORMADO}}\r\n<p>Todas las habitaciones y camas se preparan tal y como publica Rustical Travel (independientemente del número de personas que reservan y de las fluctuaciones de precio), por lo que el alojamiento estará disponible en su totalidad.</p>\r\n{{/ACCOMMODATION_OPTIONS_NO_INFORMADO}}\r\n{{ACCOMMODATION_OPTIONS}}\r\n\r\n<h5>4, 5 ó 6 noches</h5>\r\n{{#SHORT_BOOKINGS_COMUNICATION}}\r\n<p>Estos son los precios que percibe el propietario por noche para estancias de 4,5 ó 6 noches en los rangos de fechas descritos en este punto.</p>\r\n{{/SHORT_BOOKINGS_COMUNICATION}}\r\n\r\n{{NIGHT_PRICES_TABLES}}\r\n\r\n<h5>Reducción de tarifas por estancias superiores a 7 noches</h5>\r\n{{#LONG_BOOKING_CONDITIONS_NO_REDUCTION_COMUNICATION}}\r\n<p>Actualmente no se aplican tarifas con descuento para estancias largas.</p>\r\n{{/LONG_BOOKING_CONDITIONS_NO_REDUCTION_COMUNICATION}}\r\n\r\n{{#LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION}}\r\n<p>Para los rangos de fechas descritos en este punto, para las estancias de {{NUMERO_NOCHES_CON_REDUCCION_PRECIO}} ó más noches, a las tarifas que RT abona al propietario, se aplica un descuento del {{PORCENTAJE_DESCUENTO_ESTANCIAS_LARGAS}}% respecto a la tarifa para 7 noches.</p>\r\n{{/LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION}}\r\n\r\n<h5>Costes adicionales para el cliente</h5>\r\n{{#CUSTOMER_NO_ADITIONAL_COSTS_COMUNICATION}}\r\n<p>No se aplicarán costes adicionales obligatorios al cliente para el alquiler del inmueble descrito en el presente documento (ejemplo: tasas turísticas, suministros, equipamiento anunciado, toallas o ropa de cama, limpieza final y similares).</p>\r\n{{/CUSTOMER_NO_ADITIONAL_COSTS_COMUNICATION}}\r\n\r\n{{CUSTOMER_ADITIONAL_COSTS}}{{#CUSTOMER_OPTIONAL_COSTS_COMUNICATION}}\n<h5>Costes opcionales para el cliente</h5>\n{{CUSTOMER_OPTIONAL_COSTS}}\n{{/CUSTOMER_OPTIONAL_COSTS_COMUNICATION}}'
        WHERE `id`='71';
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
