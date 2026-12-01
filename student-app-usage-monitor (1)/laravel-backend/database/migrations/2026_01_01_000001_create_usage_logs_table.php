<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usage_logs', function (Blueprint $table) {
            $table->id();
            $table->string('register_number', 50)->index();
            $table->string('package_name', 191);
            $table->dateTime('logged_at')->index();
            $table->unsignedBigInteger('timestamp_ms');
            $table->timestamps();

            $table->unique(
                ['register_number', 'package_name', 'timestamp_ms'],
                'usage_logs_reg_pkg_ts_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usage_logs');
    }
};
