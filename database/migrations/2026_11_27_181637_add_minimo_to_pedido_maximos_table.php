<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedido_maximos', function (Blueprint $table) {
            $table->unsignedInteger('minimo')->default(0)->after('zona_id');
        });
    }

    public function down(): void
    {
        Schema::table('pedido_maximos', function (Blueprint $table) {
            $table->dropColumn('minimo');
        });
    }
};