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
        Schema::create('news', function (Blueprint $table) {
            $table->id();

            // Foreign key ke news_categories
            $table->foreignId('category_id')
                ->constrained('news_categories')
                ->onDelete('cascade');

            $table->date('publish_date'); // tanggal berita
            $table->string('title'); // judul berita
            $table->string('slug')->unique(); // slug untuk URL
            $table->text('short_description'); // deskripsi singkat
            $table->text('content')->nullable();
            $table->string('author'); // nama penulis
            $table->string('thumbnail')->nullable(); // path thumbnail
            $table->unsignedBigInteger('views')->default(0); // jumlah view
            $table->boolean('is_active')->default(true); // status aktif/nonaktif

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
