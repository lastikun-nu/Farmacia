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
        Schema::create('medicamentos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('laboratorio');
            $table->decimal('precio', 8, 2);
            $table->boolean('receta');
            $table->decimal('stock');
            $table->timestamps();
        });
    //Datos generado por IA, no se medicamentos de españa
        DB::table('medicamentos')->insert([
            ['nombre' => 'Dolocatil', 'laboratorio' => 'Ferrer', 'precio' => 0.67, 'receta' => true, 'stock' => 20, 'created_at'=> now(), 'updated_at' => now()],
            ['nombre' => 'ibuprofeno Normon', 'laboratorio' => 'Normon', 'precio' => '2.06', 'receta' => true, 'stock' => 100, 'created_at'=> now(), 'updated_at' => now()],
            ['nombre' => 'Efferalgan', 'laboratorio' => 'UPSA', 'precio' => 2.50, 'receta' => true, 'stock' => 40, 'created_at'=> now(), 'updated_at' => now()],
            ['nombre' => 'Gelocatil', 'laboratorio' => 'Ferrer', 'precio' => 4.95, 'receta' => true, 'stock' => 50, 'created_at'=> now(), 'updated_at' => now()],
            ['nombre' => 'Aspirina', 'laboratorio' => 'Bayer', 'precio' => 6.93, 'receta' => true, 'stock' => 200, 'created_at'=> now(), 'updated_at' => now()],
            ['nombre' => 'Espididol', 'laboratorio' => 'Zambon', 'precio' => 6.88, 'receta' => true, 'stock' => 240, 'created_at'=> now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicamentos');
    }
};
