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
        Schema::create('manajers', function (Blueprint $table) {
            $table->id();

            // Identitas responden
            $table->string('name');
            $table->enum('gender', ['L', 'P']);
            $table->integer('age');
            $table->string('education');
            $table->string('department')->nullable();
            $table->string('position')->nullable();

            // Jawaban manajer q1 - q20
            for ($i = 1; $i <= 20; $i++) {
                $table->integer('q' . $i);
            }

            // Hasil akhir
            $table->integer('total_score');
            $table->decimal('percentage', 5, 2);
            $table->string('category');
            $table->text('interpretation')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manajers');
    }
};
