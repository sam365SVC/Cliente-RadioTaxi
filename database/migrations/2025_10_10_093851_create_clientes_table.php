<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('GEA',5)->unique();
            $table->bigInteger('Usuario_id')->unique();
            $table->string('Vehiculo_Placa',9)->unique();
            $table->decimal('saldo',5,2)->default(0);
            $table->date('pagadoHasta')->default(DB::raw("CONVERT(date, DATEADD(day, 6, GETDATE()))"));
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
