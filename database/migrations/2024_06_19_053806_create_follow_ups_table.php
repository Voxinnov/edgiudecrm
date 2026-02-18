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
        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id(); // Primary key (unsignedBigInteger)
            $table->unsignedBigInteger('lead_id')->nullable(); // Foreign key, nullable for set null
            $table->unsignedBigInteger('activity_id')->nullable(); // Foreign key, nullable for set null
            $table->unsignedBigInteger('response_id')->nullable(); // Foreign key, nullable for set null
            $table->unsignedBigInteger('leadstage_id')->nullable(); // Foreign key, nullable for set null
            $table->unsignedBigInteger('updated_by')->nullable(); // Foreign key, nullable for set null
            
            // Define the foreign key constraints
            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('set null');
            $table->foreign('activity_id')->references('id')->on('activities')->onDelete('set null');
            $table->enum('followup', ['Yes', 'No'])->nullable();
            $table->date('nextschedule_date')->nullable();
            $table->json('extra_info')->nullable();
            $table->dateTime('conducted_date')->nullable();
            $table->foreign('response_id')->references('id')->on('responses')->onDelete('set null');
            $table->foreign('leadstage_id')->references('id')->on('leadstages')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            
            $table->text('notes')->nullable(); // Optional field
            $table->timestamps(); // Created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('follow_ups');
    }
};
