<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_request_id')->constrained('lab_requests')->cascadeOnDelete();
            $table->text('result_value')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->unique('lab_request_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_results');
    }
};