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
        Schema::create('forms', function (Blueprint $table) {
            $table->id();
            $table->string('formName');
            $table->string('formAction');
            $table->string('formDataStoreIn');
            $table->string('FormfieldType');
            $table->string('FormfieldName');
            $table->string('FormfieldClass');
            $table->string('FormfieldId');
            $table->string('FormfieldLavel');
            $table->string('formMethod');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forms');
    }
};
