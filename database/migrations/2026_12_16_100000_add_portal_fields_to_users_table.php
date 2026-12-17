<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('cliente')->after('password')->index();
            $table->string('empresa', 150)->nullable()->after('name');
            $table->string('ruc', 13)->nullable()->after('empresa');
            $table->string('telefono', 20)->nullable()->after('email');
            $table->boolean('activo')->default(true)->after('role');
            $table->timestamp('last_login_at')->nullable()->after('activo');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn(['role', 'empresa', 'ruc', 'telefono', 'activo', 'last_login_at']);
        });
    }
};
