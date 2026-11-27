<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_plans', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('slug')->nullable()->unique();
            $table->string('title');
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('doc_type')->default('Kế hoạch');
            $table->string('issuer')->nullable();
            $table->string('signer_name')->nullable();
            $table->string('signer_title')->nullable();
            $table->date('issue_date')->nullable();
            $table->string('place')->nullable();
            $table->text('summary')->nullable();
            $table->longText('content')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_size')->nullable();
            $table->boolean('published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_plans');
    }
};
