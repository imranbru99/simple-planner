<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiet_entries', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->string('matters');
            $table->string('can_wait');
            $table->text('reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiet_entries');
    }
};
