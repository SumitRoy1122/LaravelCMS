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
        Schema::create('metaFields', function (Blueprint $table) {
            $table->id();
            $table->string('fieldType');
            $table->string('fieldName');
            $table->string('fieldId');
            $table->string('fieldClass');
            $table->text('fieldOption');
            $table->integer('order');
            $table->integer('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('metaFields');
    }
};
