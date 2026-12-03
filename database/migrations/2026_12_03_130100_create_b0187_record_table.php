<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0187_record', function (Blueprint $table) {
            $table->id();
            $table->string('quote_no');
            $table->string('prospect_name');
            $table->date('valid_until')->nullable();
            $table->unsignedInteger('qty_good')->default(0);
            $table->unsignedInteger('qty_scrap')->default(0);
            $table->date('due_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0187_record');
    }
};
