<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('staff')->after('email'); // staff | ppr
            $table->string('nip')->nullable()->after('role');
            $table->string('department')->nullable()->after('nip');
            $table->decimal('dose_limit_msv', 8, 3)->default(20.000)->after('department');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nip', 'department', 'dose_limit_msv']);
        });
    }
};
