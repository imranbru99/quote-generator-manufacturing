<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0187_diary', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->string('location_name');
            $table->text('entry_body')->nullable();
            $table->unsignedInteger('minutes_spent')->default(0);
            $table->decimal('cost_impact', 12, 2)->default(0);
            $table->date('happened_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0187_diary');
    }
};
