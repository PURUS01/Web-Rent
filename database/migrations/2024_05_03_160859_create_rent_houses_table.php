<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rent_houses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constraint('users')->onDelete('cascade');
            $table->string('method',5);
            $table->string('category_type',25);
            $table->string('address',50);
            $table->string('province',20);
            $table->string('city',20);
            $table->integer('rooms');
            $table->integer('bathrooms');
            $table->double('price');
            $table->integer('contact_number');
            $table->string('further_details',255)->nullable();
            $table->string('first_img',255)->nullable();
            $table->string('second_img',255)->nullable();
            $table->string('third_img',255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rent_houses');
    }
};
