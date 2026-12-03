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
        Schema::create('Quotes', function (Blueprint $table) {
            $table->uuid('QuoteID')->primary()->default(DB::raw('NEWSEQUENTIALID()'));
            $table->uuid('CarID');
            $table->decimal('Price', 10, 2);
            $table->string('Repairer', 500);
            $table->text('Overview_of_work');

            $table->foreign('CarID', 'FK_Quotes_Cars')->references('CarID')->on('Cars');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Quotes');
    }
};
