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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            
            // Nullable foreign key for leads
            $table->unsignedBigInteger('lead_id')->nullable();
            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('set null');
        
            $table->string('customer_phone');
            $table->string('customer_email');
            
            // Permanent address
            $table->string('p_address1')->nullable();
            $table->string('p_address2')->nullable();
            $table->string('p_city')->nullable();
            $table->string('p_state')->nullable();
            $table->string('p_country')->nullable();
            $table->string('p_pincode')->nullable();
            
            // Correspondence address
            $table->string('c_address1')->nullable();
            $table->string('c_address2')->nullable();
            $table->string('c_city')->nullable();
            $table->string('c_state')->nullable();
            $table->string('c_country')->nullable();
            $table->string('c_pincode')->nullable();
            
            $table->string('fee_paid')->nullable();
            
            // Nullable foreign key for course, university, and college
            $table->unsignedBigInteger('course_admitted')->nullable();
            $table->foreign('course_admitted')->references('id')->on('courses')->onDelete('set null');
            
            $table->unsignedBigInteger('university_admitted')->nullable();
            $table->foreign('university_admitted')->references('id')->on('universities')->onDelete('set null');
            
            $table->unsignedBigInteger('college_admitted')->nullable();
            $table->foreign('college_admitted')->references('id')->on('colleges')->onDelete('set null');
            
            // Nullable foreign key for users (created_by and updated_by)
            $table->unsignedBigInteger('created_by')->nullable(); 
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        
            $table->unsignedBigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('customers');
    }
};
