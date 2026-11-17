<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Remembers which shopping list items a user has ticked off,
     * so the ticks are still there on their phone in the shop.
     */
    public function up(): void
    {
        Schema::create('shopping_list_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('week_start');
            $table->string('item_key', 50); // "<ingredient id>:<unit>", e.g. "12:g"
            $table->timestamps();

            $table->unique(['user_id', 'week_start', 'item_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopping_list_checks');
    }
};
