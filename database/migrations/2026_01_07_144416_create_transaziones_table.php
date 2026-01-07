<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('transazioni', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cliente_id')->constrained('clienti')->onDelete('cascade');
        $table->decimal('importo', 8, 2);
        $table->integer('punti_guadagnati')->default(0);
        $table->enum('tipo', ['acquisto', 'redeem', 'compleanno']); // tipo transazione
        $table->text('note')->nullable(); // es. "Redeem 150 punti per 10€"
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transazioni');
    }
};
