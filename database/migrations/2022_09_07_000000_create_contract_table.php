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
            CREATE TABLE IF NOT EXISTS  ohdi9_avz_contracts
              (
                 `id`          INT UNSIGNED NOT NULL auto_increment,
                 `property_id` INT UNSIGNED NOT NULL,
                 `year`        INT UNSIGNED NOT NULL,
                 `state`       VARCHAR(30) NOT NULL,
                 `status`      VARCHAR(30) NOT NULL,
                 `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                 `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
