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
            CREATE TABLE IF NOT EXISTS  ohdi9_avz_contract_history
              (
                 `id`          INT UNSIGNED NOT NULL auto_increment,
                 `property_id` INT UNSIGNED NOT NULL,
                 `created_at` datetime NOT NULL DEFAULT current_timestamp(),
                 `type` varchar(30) NOT NULL,
                 `content` longtext NOT NULL,
                 PRIMARY KEY (`id`)
              );
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('migrations');
    }
};
