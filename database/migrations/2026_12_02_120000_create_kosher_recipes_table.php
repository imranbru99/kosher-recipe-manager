<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kosher_recipes', function (Blueprint $table) {
            $table->id();
            $table->string('recipe_name');
            $table->string('category');
            $table->unsignedInteger('serves')->default(0);
            $table->boolean('passover')->default(false);
            $table->string('hechsher_note');
            $table->date('last_made')->nullable();
            $table->text('method')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kosher_recipes');
    }
};
