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
        Schema::create('sliderimage', function (Blueprint $table) {
            $table->id();
            $table->integer('sliderID');
            $table->string('images');
            $table->string('caption');
            $table->string('imageTitle');
            $table->string('anyLink');
            $table->string('linkTitle');
            $table->string('linkClickedOnnextWindow')->default(0)->comment('1=>open in new window,0=>open in same window');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sliderimage');
    }
};
