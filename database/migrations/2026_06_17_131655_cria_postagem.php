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
        Schema::create('postagem', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id');
            $table->string('autor', 60)->nullable();
            $table->string('titulo', 60);
            $table->text('texto');
            $table->timestamps();
            $table->softDeletes();

             $table->foreign('categoria_id')->references('id')->on('categoria');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::drop('postagem');
    }
};
