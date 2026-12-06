<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sanction_id')
                ->constrained('sanctions')
                ->restrictOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('collected_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('receipt_number', 100)->unique();
            $table->decimal('amount_paid', 10, 2);
            $table->dateTime('paid_at');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['student_id', 'paid_at']);
            $table->index(['sanction_id', 'paid_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
