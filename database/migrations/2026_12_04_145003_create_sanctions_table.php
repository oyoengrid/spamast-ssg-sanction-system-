
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sanctions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('attendance_id')
                ->unique()
                ->constrained('attendances')
                ->restrictOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('event_id')
                ->constrained('events')
                ->restrictOnDelete();

            $table->decimal('amount', 10, 2);
            $table->string('reason', 150);
            $table->string('status', 20)->default('unpaid');
            $table->dateTime('assessed_at');

            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index(['event_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanctions');
    }
};
