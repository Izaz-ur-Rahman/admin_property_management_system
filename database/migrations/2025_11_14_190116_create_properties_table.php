<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('location');
            $table->decimal('price', 12, 2)->default(0.00);
            $table->enum('type', ['pool','farmhouse','resort','airbnb','staycation']);
            $table->text('description')->nullable();
            $table->json('features')->nullable(); // JSON array of features
            $table->json('images')->nullable(); // JSON array of image filenames
            $table->enum('status', ['pending','approved','rejected'])->default('pending');
            $table->timestamps();
            $table->softDeletes(); // deleted_at
        });
    }

    public function down() {
        Schema::dropIfExists('properties');
    }
};
