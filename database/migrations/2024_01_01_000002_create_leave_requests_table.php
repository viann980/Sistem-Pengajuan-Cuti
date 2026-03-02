<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('leave_type_id');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('total_days');
            $table->text('reason');
            $table->string('attachment')->nullable();
            $table->enum('status', ['pending', 'approved_by_manager', 'approved', 'rejected_by_manager', 'rejected'])->default('pending');
            $table->text('manager_notes')->nullable();
            $table->unsignedBigInteger('approved_by_manager')->nullable();
            $table->timestamp('manager_approved_at')->nullable();
            $table->text('hrd_notes')->nullable();
            $table->unsignedBigInteger('approved_by_hrd')->nullable();
            $table->timestamp('hrd_approved_at')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->string('handover_to')->nullable();
            $table->text('handover_notes')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('leave_type_id')->references('id')->on('leave_types');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
