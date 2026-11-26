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
         Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('harga');
            $table->integer('durasi');
            $table->text('proposal');
            $table->boolean('is_winner')->default(false);

            $table->foreignId('project_id')->constrained();
            $table->foreignId('developer_id')->constrained('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
