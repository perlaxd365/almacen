<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->string('marca')->nullable()->after('nombre');
            $table->string('numero_serie')->nullable()->after('marca');
            $table->string('color')->nullable()->after('numero_serie');
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn(['marca', 'numero_serie', 'color']);
        });
    }
};
