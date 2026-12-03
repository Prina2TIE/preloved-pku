<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone', 20)->nullable();
            $t->string('kecamatan')->nullable();
            $t->string('campus')->nullable();
            $t->text('bio')->nullable();
            $t->string('qris_path')->nullable();
            $t->boolean('is_admin')->default(false);
            $t->boolean('is_banned')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['phone', 'kecamatan', 'campus', 'bio', 'qris_path', 'is_admin', 'is_banned']);
        });
    }
};
