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
        Schema::create('imported_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('upload_id')->default(0);
            $table->text('handle')->nullable();
            $table->string('title')->nullable();
            $table->string('sku')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->string('shopify_product_id')->nullable();
            $table->enum('status', ['pending','success','failed'])->default('pending');
            $table->string('error_message')->nullable();
            $table->foreign('upload_id')->references('id')->on('import_csv')->onDelete('cascade');
            $table->timestamps();
            // Adding indexes
            $table->index('status');
            $table->index('created_at');
            $table->index('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('imported_products');
    }
};
