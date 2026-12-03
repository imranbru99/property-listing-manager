<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0401_cash', function (Blueprint $table) {
            $table->id();
            $table->string('currency_code');
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->boolean('approved_flag')->default(false);
            $table->text('money_note')->nullable();
            $table->date('due_on')->nullable();
            $table->string('money_state');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0401_cash');
    }
};
