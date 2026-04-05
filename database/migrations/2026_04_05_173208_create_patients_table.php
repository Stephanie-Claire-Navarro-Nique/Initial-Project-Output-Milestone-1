<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('queue_no', 20);
            $table->string('name', 100);
            $table->string('mobile', 15);
            $table->foreignId('dept_id')->constrained('departments')->cascadeOnUpdate();
            $table->foreignId('status_id')->default(1)->constrained('statuses')->cascadeOnUpdate();
            $table->text('notes')->nullable();
            $table->foreignId('registered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('patients'); }
};