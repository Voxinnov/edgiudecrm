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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('agentId')->nullable();
            $table->unsignedBigInteger('listId')->nullable();
            $table->unsignedBigInteger('activity_id')->nullable();
            $table->unsignedBigInteger('leadstage_id')->nullable();
            $table->unsignedBigInteger('college_id')->nullable();
            $table->unsignedBigInteger('university_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('course_suggested')->nullable();;

            $table->string('lead_name');
            $table->string('email')->unique()->nullable();
            $table->string('phone')->unique();
            $table->string('reference_number');
            $table->string('alternate_phone')->nullable();
            $table->string('address1')->nullable();
            $table->string('address2')->nullable();
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('district')->nullable();
            $table->string('pincode')->nullable();
            $table->string('source')->nullable();
            $table->string('course_looking_for')->nullable();
            $table->foreign('course_suggested')->references('id')->on('courses')->onDelete('set null');
            $table->date('scheduled_date')->nullable();
            $table->foreign('agentId')->references('id')->on('users')->onDelete('set null');
            $table->foreign('listId')->references('id')->on('lists')->onDelete('set null');
            $table->foreign('activity_id')->references('id')->on('activities')->onDelete('set null');
            $table->foreign('leadstage_id')->references('id')->on('leadstages')->onDelete('set null');
            $table->foreign('college_id')->references('id')->on('colleges')->onDelete('set null');
            $table->foreign('university_id')->references('id')->on('universities')->onDelete('set null');
            $table->string('status')->default('Active')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
