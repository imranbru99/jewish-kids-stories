<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child_midrashim', function (Blueprint $table) {
            $table->id();
            $table->string('story_title');
            $table->string('belongs_to');
            $table->string('age_band');
            $table->date('told_on')->nullable();
            $table->boolean('told')->default(false);
            $table->string('teller');
            $table->text('script')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_midrashim');
    }
};
