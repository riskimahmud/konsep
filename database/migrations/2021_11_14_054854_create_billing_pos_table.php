<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillingPosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('billing_pos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('order_id', 6)->nullable();
            $table->string('dinning_table_pos_title')->nullable();
            $table->foreignUuid('menu_pos_id')->nullable();
            $table->string('menu_pos_title')->nullable();
            $table->integer('menu_pos_count')->nullable();
            $table->integer('menu_pos_price')->nullable();
            $table->string('menu_pos_status_order', 1)->default(0);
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
        Schema::dropIfExists('billing_pos');
    }
}
