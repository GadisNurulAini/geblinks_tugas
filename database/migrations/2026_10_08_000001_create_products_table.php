<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category');
            $table->unsignedInteger('price');
            $table->string('summary');
            $table->text('description');
            $table->json('features')->nullable();
            $table->string('emoji')->default('🎀');
            $table->string('color')->default('pink'); // pink | matcha
            $table->string('tokopedia_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
