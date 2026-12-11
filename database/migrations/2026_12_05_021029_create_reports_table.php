<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('reportable'); // reportable_id + reportable_type + índice
            $table->string('reason'); // spam, acoso, contenido inapropiado, etc.
            $table->text('details')->nullable(); // explicación opcional del usuario
            $table->string('status')->default('pending'); // pending, reviewed, dismissed
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            // Un usuario solo puede reportar una vez el mismo objeto
            $table->unique(['user_id', 'reportable_id', 'reportable_type'], 'unique_user_report');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};