<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->string('judul')->unique();
            $table->string('slug')->unique();
            $table->mediumText('excerpt')->nullable();
            $table->text('body')->nullable();
            $table->integer('kategori')->nullable();
            $table->string('bigimage')->nullable();
            $table->string('thumbimage')->nullable();
            $table->string('figcaption')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('posts');
    }
};
