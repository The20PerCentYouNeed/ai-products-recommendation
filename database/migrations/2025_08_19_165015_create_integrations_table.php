<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('integrations', function (Blueprint $table) {
            $table->morphs('integrationable');

            $table->string('id')->nullable();
            $table->string('name')->nullable();
            $table->string('hash')->nullable();
            $table->unique(['name', 'id'], 'unique_source_id');

            $table->timestamps();
        });
    }

    /**
     * @codeCoverageIgnore
     */
    public function down()
    {
        Schema::dropIfExists('integrations');
    }
};
