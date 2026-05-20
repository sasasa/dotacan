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
            $table->string('area', 100)->nullable()->after('email');
            $table->string('instrument', 100)->nullable()->after('area');
            $table->string('sns_url', 255)->nullable()->after('instrument');
            $table->tinyInteger('is_admin')->default(0)->after('sns_url');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['area', 'instrument', 'sns_url', 'is_admin', 'deleted_at']);
        });
    }
};
