<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->date('prediction_date');
            $table->integer('predicted_sales');
            $table->decimal('confidence_score', 5, 4); // 0.0000 to 1.0000
            $table->json('factors'); // Weather, events, historical data, etc.
            $table->integer('actual_sales')->nullable();
            $table->decimal('accuracy_score', 5, 4)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_predictions');
    }
};
