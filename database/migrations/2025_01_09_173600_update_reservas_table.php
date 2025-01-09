<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Actualización de la template con ID 91
        DB::table('ohdi9_avz_templates')
            ->where('id', '91')
            ->update([
                'cuerpo' => '<p>Dear {{PROPIEDAD_MEET_AND_GREET_GIVEN_NAME}} and {{RESERVA_NAME}},</p>
                            <p>With your holiday just 7 days away, we are sending a friendly reminder to ensure everything is on track for your arrival.</p>
                            <p>If you\'ve already been in touch, disregard this message. Otherwise, as the accommodation owner, {{PROPIEDAD_MEET_AND_GREET_GIVEN_NAME}}, please contact {{RESERVA_NAME}} to confirm all check-in details, such as arrival time, directions, and other helpful information.</p>
                            <p>{{RESERVA_NAME}} has your contact details and will expect your message (email, phone or Whatsapp) if you haven\'t connected yet.</p>
                            <p>{{RESERVA_NAME}}, if you have specific questions regarding your arrival, please share them with {{PROPIEDAD_MEET_AND_GREET_GIVEN_NAME}} via email, phone or WhatsApp.</p>
                            <p>Please don\'t hesitate to reply to this email if there\'s anything else we can assist with.</p>
                            <p>We wish you both a smooth check-in and a fantastic stay!</p>
                            <p>Warm regards,</p>
                            <p>{{USER_ADMINISTRATOR}}</p>',
                'cuerpo_lnges' => '<p>Estimados {{PROPIEDAD_MEET_AND_GREET_GIVEN_NAME}} y {{RESERVA_NAME}},</p>
                            <p>Con su estancia a solo 7 días, les enviamos un recordatorio amable para asegurar que todo esté listo para su llegada.</p>
                            <p>Si ya han estado en contacto, pueden ignorar este mensaje. En caso contrario, como propietario del alojamiento, {{PROPIEDAD_MEET_AND_GREET_GIVEN_NAME}},, le pedimos que se ponga en contacto con {{RESERVA_NAME}} para confirmar todos los detalles del check-in, como la hora de llegada, indicaciones y cualquier otra información relevante.</p>
                            <p>{{RESERVA_NAME}} ya tiene tus datos de contacto y estará esperando tu mensaje (por email, teléfono o WhatsApp) si aún no te has puesto en contacto.</p>
                            <p>{{RESERVA_NAME}}, si tiene alguna pregunta específica sobre su llegada, no dude en contactar a {{PROPIEDAD_MEET_AND_GREET_GIVEN_NAME}} a través de email, teléfono o WhatsApp.</p>
                            <p>Si podemos ayudarles en algo más, no duden en responder a este email.</p>
                            <p>¡Les deseamos a ambos un check-in sin inconvenientes y una estancia fantástica!</p>
                            <p>Saludos cordiales,</p>
                            <p>{{USER_ADMINISTRATOR}}</p>',
            ]);
    }
};
