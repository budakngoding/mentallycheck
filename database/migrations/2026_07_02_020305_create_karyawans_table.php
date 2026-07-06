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
        Schema::create('karyawans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('gender', ['L', 'P']);
            $table->integer('age');
            $table->string('education');
            $table->string('department')->nullable();
            $table->string('position')->nullable();
            // Jawaban karyawan q1 - q12
            for ($i = 1; $i <= 12; $i++) {
                $table->integer('q' . $i);
            }

            // Skor dimensi
            $table->integer('emotional_score');
            $table->integer('depersonalization_score');
            $table->integer('personal_achievement_score');

            // Hasil akhir
            $table->integer('total_score');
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
        Schema::dropIfExists('karyawans');
    }
};
