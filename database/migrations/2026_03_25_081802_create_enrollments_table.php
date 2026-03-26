<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    //     public function up(): void
    //     {
    //         Schema::create('enrollments', function (Blueprint $table) {
    //     $table->id();
    //     $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    //     $table->foreignId('grade_id')->constrained('grades')->onDelete('cascade');
    //     $table->date('enrolled_date');
    //     $table->enum('status', ['active', 'completed', 'dropped'])->default('active');
    //     $table->text('notes')->nullable();
    //     $table->unique(['user_id', 'grade_id']); // prevent duplicate enrollment
    //     $table->timestamps();
    // });
    // 
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('user_table_Description')->onDelete('cascade');
            $table->unsignedBigInteger('grade_id');
            $table->foreign('grade_id')->references('id')->on('grades')->onDelete('cascade');
            $table->date('enrolled_date');
            $table->enum('status', ['active', 'completed', 'dropped'])->default('active');
            $table->text('notes')->nullable();

            // Remove this — it only blocks same grade
            // $table->unique(['user_id', 'grade_id']);

            // Only one active enrollment per user allowed
            $table->unique(['user_id', 'status']); // handled in service logic

            $table->timestamps();
        });
    }




    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
