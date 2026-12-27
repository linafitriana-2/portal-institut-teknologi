<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('researcher_id')->constrained('researchers')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('type');
            $table->unsignedSmallInteger('year');
            $table->string('venue');
            $table->string('publisher')->nullable();
            $table->string('identifier')->nullable();
            $table->text('keywords')->nullable();
            $table->longText('abstract');
            $table->string('doi_url')->nullable();
            $table->timestamps();

            $table->index(['year', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
