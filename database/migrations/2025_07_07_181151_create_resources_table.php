<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resource_type_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('url_or_address');
            $table->text('description')->nullable();
            $table->integer('check_interval')->default(300); // seconds
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_checked_at')->nullable();
            $table->string('current_status')->default('pending');
            $table->decimal('current_response_time', 8, 3)->nullable();
            $table->json('location_data')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('resources');
    }
};
