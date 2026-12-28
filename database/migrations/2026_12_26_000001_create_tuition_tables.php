<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_platform_admin')->default(false)->after('password');
        });

        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('city')->nullable();
            $table->string('status')->default('active');
            $table->string('timezone')->default('Asia/Colombo');
            $table->unsignedInteger('platform_fee_cents')->default(5000);
            $table->timestamps();
        });

        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role');
            $table->string('title')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
            $table->unique(['tenant_id', 'user_id']);
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('admission_no');
            $table->string('full_name');
            $table->string('grade');
            $table->string('parent_name');
            $table->string('parent_mobile');
            $table->string('parent_relationship')->default('Guardian');
            $table->string('parent_locale')->default('Sinhala');
            $table->string('status')->default('active');
            $table->timestamps();
            $table->unique(['tenant_id', 'admission_no']);
            $table->index(['tenant_id', 'parent_mobile']);
        });

        Schema::create('tuition_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_membership_id')->nullable()->constrained('memberships')->nullOnDelete();
            $table->string('name');
            $table->string('grade');
            $table->string('subject');
            $table->string('mode');
            $table->string('room')->nullable();
            $table->unsignedTinyInteger('weekday')->nullable();
            $table->time('starts_at')->nullable();
            $table->time('ends_at')->nullable();
            $table->unsignedInteger('fee_cents');
            $table->unsignedInteger('teacher_bps')->default(7500);
            $table->unsignedInteger('capacity')->default(40);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('enrolments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tuition_class_id')->constrained('tuition_classes')->cascadeOnDelete();
            $table->string('status')->default('active');
            $table->date('starts_on');
            $table->timestamps();
            $table->unique(['student_id', 'tuition_class_id']);
        });

        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('enrolment_id')->constrained()->cascadeOnDelete();
            $table->string('serial')->unique();
            $table->string('token', 64)->unique();
            $table->timestamp('issued_at');
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
        });

        Schema::create('class_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tuition_class_id')->constrained('tuition_classes')->cascadeOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('status')->default('upcoming');
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_session_id')->constrained('class_sessions')->cascadeOnDelete();
            $table->foreignId('enrolment_id')->constrained()->cascadeOnDelete();
            $table->string('result');
            $table->dateTime('marked_at');
            $table->string('source')->default('scan');
            $table->timestamps();
            $table->unique(['class_session_id', 'enrolment_id']);
        });

        Schema::create('charges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('enrolment_id')->constrained()->cascadeOnDelete();
            $table->date('fee_month');
            $table->unsignedInteger('amount_cents');
            $table->unsignedInteger('paid_cents')->default(0);
            $table->unsignedInteger('teacher_bps');
            $table->string('status')->default('open');
            $table->timestamps();
            $table->unique(['enrolment_id', 'fee_month']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cashier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('receipt_no');
            $table->string('method');
            $table->unsignedInteger('amount_cents');
            $table->string('status')->default('paid');
            $table->dateTime('paid_at');
            $table->timestamps();
            $table->unique(['tenant_id', 'receipt_no']);
        });

        Schema::create('allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('charge_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('amount_cents');
            $table->unsignedInteger('teacher_cents');
            $table->unsignedInteger('institute_cents');
            $table->timestamps();
        });

        Schema::create('payment_notices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->string('parent_name');
            $table->string('parent_mobile');
            $table->text('sms_body');
            $table->text('whatsapp_url');
            $table->string('status')->default('ready');
            $table->timestamps();
        });

        Schema::create('platform_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->date('service_month');
            $table->unsignedInteger('registered_students')->default(0);
            $table->unsignedInteger('paying_students')->default(0);
            $table->unsignedInteger('amount_cents')->default(0);
            $table->string('status')->default('pending');
            $table->timestamps();
            $table->unique(['tenant_id', 'service_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_invoices');
        Schema::dropIfExists('payment_notices');
        Schema::dropIfExists('allocations');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('charges');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('class_sessions');
        Schema::dropIfExists('cards');
        Schema::dropIfExists('enrolments');
        Schema::dropIfExists('tuition_classes');
        Schema::dropIfExists('students');
        Schema::dropIfExists('memberships');
        Schema::dropIfExists('tenants');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_platform_admin');
        });
    }
};
