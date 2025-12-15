<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('robotics_part_id')->constrained()->onDelete('cascade');
            $table->string('alert_type'); // maintenance_required, lost, damaged
            $table->text('message');
            $table->integer('usage_count_at_alert');
            $table->enum('status', ['pending', 'acknowledged', 'resolved'])->default('pending');
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('acknowledged_by')->nullable()->constrained('users');
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_alerts');
    }
};
