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
            Schema::create('comentario', function (Blueprint $table) {
                $table->id();
                $table->foreignId('postagem_id');
                $table->string('autor', 60)->nullable();
                $table->text('texto');
                $table->timestamps();
                $table->softDeletes();
                $table->foreign('postagem_id')->references('id')->on('postagem');
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::drop('comentario');
        }
    };
