<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('manhwas', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('title');
            $table->string('description')->nullable();
            $table->string('status')->nullable();
            $table->string('author')->nullable();
            $table->string('artist')->nullable();
            $table->string('genres')->nullable();
            $table->float('rating')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manhwas');
    }
};
