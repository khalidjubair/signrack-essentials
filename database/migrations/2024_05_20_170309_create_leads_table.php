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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name')->nullable();
            $table->string('company_name')->nullable();
            $table->string('email_address')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('source')->nullable();
            $table->string('street_address')->nullable();

            $table->string('height')->nullable();
            $table->string('width')->nullable();
            $table->string('visibility')->nullable();
            $table->string('display_model')->nullable();
            $table->string('pixel_pitch')->nullable();
            $table->string('installation')->nullable();
            $table->string('existing_structure')->nullable();
            $table->string('backlit')->nullable();
            $table->string('lightbox_height')->nullable();
            $table->string('lightbox_width')->nullable();
            $table->string('price')->nullable();
            $table->longText('description')->nullable();

            $table->unsignedBigInteger("created_by")->nullable();
            $table->unsignedBigInteger("updated_by")->nullable();
            $table->unsignedBigInteger("deleted_by")->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
