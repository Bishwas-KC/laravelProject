<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('grades', function (Blueprint $table) {
    $table->id();
    $table->string('name');           // Grade 1, Grade 2, Class A
    $table->string('section')->nullable(); // A, B, C
    $table->text('description')->nullable();
    $table->integer('capacity')->default(30); // max students
    $table->enum('status', ['active', 'inactive'])->default('active');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
