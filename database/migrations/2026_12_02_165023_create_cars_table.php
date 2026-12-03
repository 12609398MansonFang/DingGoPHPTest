<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('Cars', function (Blueprint $table) {
            $table->uuid('CarID')->primary()->default(DB::raw('NEWSEQUENTIALID()'));
            $table->string('License_plate', 20);
            $table->string('License_state', 20);
            $table->string('Vin', 20)->unique();
            $table->smallInteger('Year');
            $table->string('Color', 20);
            $table->string('Make', 20);
            $table->string('Model', 50);
            $table->unique(['License_plate', 'License_state'],'UQ_Cars_License');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Cars');
    }
};
