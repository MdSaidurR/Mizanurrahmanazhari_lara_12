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
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->string('image')->default(null);
            $table->string('topic');
             $table->unsignedBigInteger('cate_id');
            $table->string('author');
            $table->string('status')->default('Draft');
            $table->string('title');
            $table->text('link');
            $table->string('slug');
            $table->longtext('description')->nullable();
             $table->foreign('cate_id')
                  ->references('id')
                  ->on('categories')
                  ->onDelete('restrict');
            $table->foreign('created_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('restrict');
            $table->foreign('updated_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
