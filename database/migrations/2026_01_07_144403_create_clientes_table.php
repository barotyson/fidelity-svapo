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
    Schema::create('clienti', function (Blueprint $table) {
        $table->id();
        $table->string('nome');
        $table->string('cognome');
        $table->string('telefono')->nullable();        // per mandare WhatsApp/SMS
        $table->string('email')->nullable();
        $table->date('compleanno')->nullable();        // per sconto compleanno
        $table->integer('punti_attuali')->default(0);
        $table->decimal('totale_speso', 10, 2)->default(0); // per statistiche future
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clienti');
    }
};
