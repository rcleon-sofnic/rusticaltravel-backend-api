<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        // Modificación de la tabla
        Schema::table('ohdi9_avz_reservas', function (Blueprint $table) {
            $table->integer('pre_liaison_reminder_sent')->default(0);
            $table->integer('pre_liaison_reminder_automatic')->default(1);
            $table->dateTime('pre_liaison_reminder_sent_date')->nullable();
        });
        /*
        // TODO: Quizá falle el pipeline, pintará este mensaje
                    $msg = "
        UPDATE ohdi9_avz_reservas SET arrival = '1970-01-01' WHERE arrival IS NULL;
        UPDATE ohdi9_avz_reservas SET created_at = '1970-01-01' WHERE created_at IS NULL;
        update ohdi9_avz_reservas SET created_at = '1970-01-01' WHERE created_at = '0000-00-00 00:00:00';
        UPDATE ohdi9_avz_reservas SET departure = '1970-01-01' WHERE departure IS NULL;
        SET sql_mode = ''; // Esta SQL SOLO si fallan las anteriores
        */
        // Nueva template
        DB::table('ohdi9_avz_templates')->insert([
            'id' => '91',
            'nombre' => 'Preliaison (REMINDER 7 days before )',
            'nombre_lnges' => 'Preliaison (REMINDER 7 days before )',
            'tipo' => '',
            'asunto' => 'Reminder: Upcoming Stay and Check-in Arrangements -Web Ref {{PROPIEDAD_REFERENCIA}}',
            'asunto_lnges' => 'Recordatorio: Próxima estancia y detalles de check-in - Ref Web {{PROPIEDAD_REFERENCIA}}',
            'cuerpo' => '<p>Dear {{PROPIEDAD_MEET_AND_GREET_NAME}} and {{RESERVA_NAME}} {{RESERVA_SURNAME}},</p>
                        <p>With your holiday just 7 days away, we are sending a friendly reminder to ensure everything is on track for your arrival.</p>
                        <p>If you\'ve already been in touch, disregard this message. Otherwise, as the accommodation owner, {{PROPIEDAD_MEET_AND_GREET_NAME}}, please contact {{RESERVA_NAME}} {{RESERVA_SURNAME}} to confirm all check-in details, such as arrival time, directions, and other helpful information.</p>
                        <p>{{RESERVA_NAME}} {{RESERVA_SURNAME}} has your contact details and will expect your message (email, phone or Whatsapp) if you haven\'t connected yet.</p>
                        <p>{{RESERVA_NAME}} {{RESERVA_SURNAME}}, if you have specific questions regarding your arrival, please share them with {{PROPIEDAD_MEET_AND_GREET_NAME}} via email, phone or WhatsApp.</p>
                        <p>Please don\'t hesitate to reply to this email if there\'s anything else we can assist with.</p>
                        <p>We wish you both a smooth check-in and a fantastic stay!</p>
                        <p>Warm regards,</p>
                        <p>{{USER_ADMINISTRATOR}}</p>',
            'cuerpo_lnges' => '<p>Estimados {{PROPIEDAD_MEET_AND_GREET_NAME}} y {{RESERVA_NAME}} {{RESERVA_SURNAME}},</p>
                        <p>Con su estancia a solo 7 días, les enviamos un recordatorio amable para asegurar que todo esté listo para su llegada.</p>
                        <p>Si ya han estado en contacto, pueden ignorar este mensaje. En caso contrario, como propietario del alojamiento, {{PROPIEDAD_MEET_AND_GREET_NAME}},, le pedimos que se ponga en contacto con {{RESERVA_NAME}} {{RESERVA_SURNAME}} para confirmar todos los detalles del check-in, como la hora de llegada, indicaciones y cualquier otra información relevante.</p>
                        <p>{{RESERVA_NAME}} {{RESERVA_SURNAME}} ya tiene tus datos de contacto y estará esperando tu mensaje (por email, teléfono o WhatsApp) si aún no te has puesto en contacto.</p>
                        <p>{{RESERVA_NAME}} {{RESERVA_SURNAME}}, si tiene alguna pregunta específica sobre su llegada, no dude en contactar a {{PROPIEDAD_MEET_AND_GREET_NAME}} a través de email, teléfono o WhatsApp.</p>
                        <p>Si podemos ayudarles en algo más, no duden en responder a este email.</p>
                        <p>¡Les deseamos a ambos un check-in sin inconvenientes y una estancia fantástica!</p>
                        <p>Saludos cordiales,</p>
                        <p>{{USER_ADMINISTRATOR}}</p>',
            'cuerpo_invoice' => ''
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ohdi9_avz_reservas', function (Blueprint $table) {
            $table->dropColumn('pre_liaison_reminder_sent');
            $table->dropColumn('pre_liaison_reminder_automatic');
            $table->dropColumn('pre_liaison_reminder_sent_date');
        });

        // Eliminar el registro insertado
        DB::table('ohdi9_avz_templates')->where('id', '91')->delete();
    }
};
