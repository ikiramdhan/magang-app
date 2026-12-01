<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 10)->default('magang')->after('password'); // admin|mentor|magang
            $t->string('phone', 30)->nullable();
            $t->string('school')->nullable();
            $t->string('avatar')->nullable();
            $t->date('start_date')->nullable();
            $t->date('end_date')->nullable();
            $t->boolean('is_active')->default(true);
        });

        Schema::create('mentor_intern', function (Blueprint $t) {
            $t->id();
            $t->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('intern_id')->constrained('users')->cascadeOnDelete();
            $t->unique(['mentor_id', 'intern_id']);
        });

        Schema::create('tasks', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('description')->nullable();
            $t->foreignId('assigned_to')->constrained('users')->cascadeOnDelete();
            $t->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $t->string('source', 10)->default('mentor'); // mentor|self
            $t->string('priority', 10)->default('sedang'); // rendah|sedang|tinggi
            $t->string('status', 12)->default('belum'); // belum|dikerjakan|review|revisi|selesai
            $t->date('task_date');
            $t->date('due_date')->nullable();
            $t->text('intern_note')->nullable();
            $t->text('review_comment')->nullable();
            $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('submitted_at')->nullable();
            $t->timestamp('reviewed_at')->nullable();
            $t->timestamps();
            $t->index(['assigned_to', 'status']);
            $t->index('task_date');
        });

        Schema::create('task_files', function (Blueprint $t) {
            $t->id();
            $t->foreignId('task_id')->constrained()->cascadeOnDelete();
            $t->string('kind', 10)->default('bukti'); // lampiran|bukti
            $t->string('path');
            $t->string('name');
            $t->string('mime', 100)->nullable();
            $t->timestamps();
        });

        Schema::create('attendances', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('date');
            $t->string('status', 10)->default('hadir'); // hadir|terlambat|izin|sakit|alpa
            $t->timestamp('check_in_at')->nullable();
            $t->timestamp('check_out_at')->nullable();
            $t->decimal('in_lat', 10, 7)->nullable();
            $t->decimal('in_lng', 10, 7)->nullable();
            $t->unsignedInteger('in_distance')->nullable();
            $t->unsignedInteger('in_accuracy')->nullable();
            $t->string('in_selfie')->nullable();
            $t->decimal('out_lat', 10, 7)->nullable();
            $t->decimal('out_lng', 10, 7)->nullable();
            $t->unsignedInteger('out_distance')->nullable();
            $t->string('out_selfie')->nullable();
            $t->string('note')->nullable();
            $t->string('mentor_note')->nullable();
            $t->boolean('signed')->default(false); // paraf mentor di logbook
            $t->timestamps();
            $t->unique(['user_id', 'date']);
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('task_files');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('mentor_intern');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'phone', 'school', 'avatar', 'start_date', 'end_date', 'is_active']));
    }
};
