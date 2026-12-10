<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Visitors asking us to find an offer for a product they couldn't find.
     */
    public function up(): void
    {
        Schema::create('offer_requests', function (Blueprint $table) {
            $table->id();
            $table->string('product_name', 150);
            $table->text('details')->nullable();
            $table->json('links')->nullable(); // up to 3 URLs of similar products
            $table->string('name', 100)->nullable();
            $table->string('phone', 20)->nullable(); // normalized to +9665XXXXXXXX
            $table->string('email', 191)->nullable();
            $table->string('locale', 5)->nullable();
            $table->string('status', 20)->default('new')->index(); // new, in_progress, offered, closed
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_requests');
    }
};
