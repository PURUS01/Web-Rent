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
        Schema::create('send_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_id')->constraint('users')->onDelete('cascade');
            $table->string('email',50);
            $table->string('name',25);
            $table->integer('to_id');
            $table->string('category_type',25);
            $table->string('method_type',5);
            $table->integer('property_id');
            $table->string('response',10)->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('send_requests');
    }
};
