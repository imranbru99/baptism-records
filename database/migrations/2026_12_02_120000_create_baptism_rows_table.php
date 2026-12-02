<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('baptism_rows', function (Blueprint $table) {
            $table->id();
            $table->string('candidate');
            $table->date('baptized_on')->nullable();
            $table->string('minister');
            $table->string('godparents');
            $table->boolean('infant')->default(false);
            $table->string('register_no');
            $table->text('margin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('baptism_rows');
    }
};
