<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('queue_counters', function (Blueprint $table) {
            $table->foreignId('dept_id')->primary()->constrained('departments')->cascadeOnUpdate();
            $table->integer('counter')->default(0);
            $table->date('last_reset')->default(now());
        });
    }
    public function down(): void { Schema::dropIfExists('queue_counters'); }
};