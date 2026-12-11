<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_logs', function (Blueprint $table) {
            $table->id('log_id');
            $table->string('service', 20);
            $table->string('method', 10);
            $table->string('url');
            $table->unsignedSmallInteger('status');
            $table->text('request_body')->nullable();
            $table->text('response_body')->nullable();
            $table->unsignedInteger('duration_ms');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_logs');
    }
};
