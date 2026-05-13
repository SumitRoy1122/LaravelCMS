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
        Schema::create('pages', function (Blueprint $table) {
             $table->id(); // Auto-incrementing ID as primary key
            $table->string('title'); // A string column for the page title
            $table->string('slug')->unique(); // A unique string column for the URL slug
            $table->text('content')->nullable(); // A text column for the page body, can be null
            $table->integer('status')->default(1)->comment('1=>draft,2=>active,3=>inactive'); // A string column with a default value
            $table->integer('type')->comment('1=>dynamic,2=>static'); // A string column with a default value
            $table->string('customTemplate');
            $table->integer('parentID');
            $table->string('metaTitle');
            $table->text('metaDescription');
            $table->text('headerTags');
            $table->string('headerImage');
            $table->string('thumbnail');
            $table->integer('sliderID');
            $table->integer('formID');
            $table->integer('layoutID');
            $table->integer('createdBy');
            $table->text('filelog')->comment('any action happen like edit/delete/upload ll be tracked');
            $table->integer('deleted')->default(1)->comment('1=>not_deleted,2=>temporary_deleted');
            $table->timestamps(); // Adds created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
