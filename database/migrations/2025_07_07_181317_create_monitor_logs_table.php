<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('monitor_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resource_id')->constrained()->onDelete('cascade');
            $table->string('status');
            $table->decimal('response_time', 8, 3)->nullable();
            $table->integer('http_code')->nullable();
            $table->text('error_message')->nullable();
            $table->json('response_headers')->nullable();
            $table->json('location_data')->nullable();
            $table->timestamp('checked_at');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('monitor_logs');
    }
};
