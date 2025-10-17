<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenuImagePosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menu_image_pos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('menu_pos_id')->constrained()->onDelete('cascade');
            $table->string('photo_url')->nullable()->default('-');
            $table->boolean('status')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('menu_image_pos');
    }
}
