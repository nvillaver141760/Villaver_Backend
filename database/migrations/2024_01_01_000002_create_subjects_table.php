<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('title');
            $table->integer('units');
            $table->enum('semester', ['1st Semester', '2nd Semester', 'Summer']);
            $table->enum('term', ['Per Semester', 'Per Term', 'Both'])->default('Per Semester');
            $table->foreignId('program_id')->constrained()->onDelete('cascade');
            $table->json('prerequisites')->nullable();  // array of subject IDs
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
