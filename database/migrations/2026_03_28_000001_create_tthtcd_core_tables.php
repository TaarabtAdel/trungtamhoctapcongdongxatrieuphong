<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('slogan')->nullable();
            $table->string('hotline', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->text('seo_description')->nullable();
            $table->json('hidden_sections')->nullable();
            $table->timestamps();
        });

        Schema::create('program_groups', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('short_title')->nullable();
            $table->string('icon', 30)->default('school');
            $table->string('color', 120)->nullable();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title')->nullable();
            $table->string('unit')->nullable();
            $table->string('phone', 30)->nullable();
            $table->json('specialties')->nullable();
            $table->string('username')->nullable()->unique();
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('gender', ['Nam', 'Nữ'])->default('Nam');
            $table->unsignedSmallInteger('birth_year')->nullable();
            $table->string('village')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('occupation')->nullable();
            $table->date('joined_at')->nullable();
            $table->string('username')->nullable()->unique();
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_group_id')->nullable()->constrained('program_groups')->nullOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('mode', 20)->default('truc-tuyen');
            $table->string('level')->nullable();
            $table->unsignedSmallInteger('hours')->default(0);
            $table->string('cover')->nullable();
            $table->text('summary')->nullable();
            $table->json('objectives')->nullable();
            $table->json('lessons')->nullable();
            $table->boolean('published')->default(false);
            $table->timestamps();
        });

        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('mode', 20)->default('ket-hop');
            $table->string('location')->nullable();
            $table->string('online_link')->nullable();
            $table->json('weekdays')->nullable();
            $table->string('start_time', 5)->nullable();
            $table->string('end_time', 5)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedSmallInteger('capacity')->default(30);
            $table->json('student_ids')->nullable();
            $table->string('status', 20)->default('sap-mo');
            $table->timestamps();
        });

        Schema::create('class_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->date('session_date');
            $table->string('topic')->nullable();
            $table->json('attendance')->nullable();
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 20)->default('tin-tuc');
            $table->string('category')->nullable();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->longText('content')->nullable();
            $table->string('image')->nullable();
            $table->date('published_date')->nullable();
            $table->string('author')->nullable();
            $table->string('status', 20)->default('nhap');
            $table->boolean('featured')->default(false);
            $table->unsignedBigInteger('views')->default(0);
            $table->json('attachments')->nullable();
            $table->text('review_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('title');
            $table->string('doc_type')->nullable();
            $table->string('level')->nullable();
            $table->string('issuer')->nullable();
            $table->date('issue_date')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_size')->nullable();
            $table->timestamps();
        });

        Schema::create('library_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type', 20)->default('ebook');
            $table->string('group_slug')->nullable();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('format')->nullable();
            $table->string('author')->nullable();
            $table->unsignedBigInteger('views')->default(0);
            $table->text('description')->nullable();
            $table->string('external_url')->nullable();
            $table->timestamps();
        });

        Schema::create('calendar_events', function (Blueprint $table) {
            $table->id();
            $table->date('event_date');
            $table->string('start_time', 5)->nullable();
            $table->string('end_time', 5)->nullable();
            $table->string('title');
            $table->string('kind', 20)->default('hoat-dong');
            $table->string('location')->nullable();
            $table->string('audience')->nullable();
            $table->string('host')->nullable();
            $table->timestamps();
        });

        Schema::create('heritage_sites', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->string('location')->nullable();
            $table->string('rank')->nullable();
            $table->string('kind')->nullable();
            $table->string('decision')->nullable();
            $table->text('summary')->nullable();
            $table->text('note')->nullable();
            $table->json('article')->nullable();
            $table->json('visit_tips')->nullable();
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('album')->nullable();
            $table->string('type', 10)->default('image');
            $table->string('media_path')->nullable();
            $table->string('external_url')->nullable();
            $table->date('item_date')->nullable();
            $table->string('duration')->nullable();
            $table->timestamps();
        });

        Schema::create('exemplary_people', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->string('village')->nullable();
            $table->string('headline')->nullable();
            $table->longText('story')->nullable();
            $table->json('achievements')->nullable();
            $table->string('avatar')->nullable();
            $table->timestamps();
        });

        Schema::create('staff_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position')->nullable();
            $table->text('duty')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('group_key', 30)->default('can-bo');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('phone', 30);
            $table->unsignedSmallInteger('birth_year')->nullable();
            $table->string('village')->nullable();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('topic')->nullable();
            $table->string('preferred_mode', 20)->nullable();
            $table->string('preferred_time')->nullable();
            $table->text('note')->nullable();
            $table->string('status', 20)->default('moi');
            $table->timestamps();
        });

        Schema::create('survey_responses', function (Blueprint $table) {
            $table->id();
            $table->string('age_group')->nullable();
            $table->json('topics')->nullable();
            $table->json('time_slots')->nullable();
            $table->string('mode', 20)->nullable();
            $table->text('suggestion')->nullable();
            $table->timestamps();
        });

        Schema::create('feedback_messages', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 30)->default('gop-y');
            $table->string('full_name');
            $table->string('phone', 30)->nullable();
            $table->string('title')->nullable();
            $table->text('content');
            $table->string('status', 20)->default('moi');
            $table->text('reply')->nullable();
            $table->timestamps();
        });

        Schema::create('monthly_stats', function (Blueprint $table) {
            $table->id();
            $table->string('month', 7)->unique();
            $table->unsignedInteger('visits')->default(0);
            $table->unsignedInteger('learns')->default(0);
            $table->timestamps();
        });

        Schema::create('course_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->timestamp('enrolled_at')->nullable();
            $table->json('completed_lessons')->nullable();
            $table->json('scores')->nullable();
            $table->string('last_lesson_id')->nullable();
            $table->timestamp('last_access')->nullable();
            $table->unique(['student_id', 'course_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->default('admin')->after('password');
            }
            if (! Schema::hasColumn('users', 'display_name')) {
                $table->string('display_name')->nullable()->after('name');
            }
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 30)->nullable();
            }
            if (! Schema::hasColumn('users', 'teacher_id')) {
                $table->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            }
            if (! Schema::hasColumn('users', 'student_id')) {
                $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_progress');
        Schema::dropIfExists('monthly_stats');
        Schema::dropIfExists('feedback_messages');
        Schema::dropIfExists('survey_responses');
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('staff_members');
        Schema::dropIfExists('exemplary_people');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('heritage_sites');
        Schema::dropIfExists('calendar_events');
        Schema::dropIfExists('library_items');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('class_sessions');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('students');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('program_groups');
        Schema::dropIfExists('site_settings');
    }
};