<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            $table->string('name',100);
            $table->enum('species',['dog','cat','other'])->default('dog');
            $table->string('breed',100)->nullable();
            $table->enum('sex',['female','male'])->nullable();
            $table->unsignedInteger('age_months')->nullable();
            $table->enum('size',['small','medium','large'])->nullable();
            $table->string('city',80)->nullable();
            $table->text('description')->nullable();
            $table->enum('status',['available','reserved','adopted'])->default('available');
            $table->string('cover_url')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();
            $table->index(['species','size','city','status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
