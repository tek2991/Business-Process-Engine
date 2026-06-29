<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_process_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('key')->index(); // e.g. property_onboarding
            $table->string('name');
            $table->integer('version')->default(1);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->unique(['key', 'version']);
        });

        Schema::create('business_process_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('definition_id')->constrained('business_process_definitions')->cascadeOnDelete();
            $table->string('name');
            $table->integer('stage')->default(1);
            $table->string('handler'); // String key for the registry
            $table->json('config')->nullable();
            $table->integer('timeout_days')->nullable();
            $table->timestamps();
        });

        Schema::create('business_process_instances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('definition_id')->constrained('business_process_definitions')->cascadeOnDelete();
            $table->morphs('subject'); // e.g. Property, Tenancy
            $table->string('status')->default('running'); // running, completed, failed, cancelled, paused
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('business_process_step_instances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instance_id')->constrained('business_process_instances')->cascadeOnDelete();
            $table->foreignId('step_id')->constrained('business_process_steps')->cascadeOnDelete();
            $table->string('status')->default('pending'); // pending, completed, skipped, failed, retrying, waiting
            $table->json('metadata')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('business_process_variables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instance_id')->constrained('business_process_instances')->cascadeOnDelete();
            $table->string('key')->index();
            $table->json('value')->nullable();
            $table->string('type')->default('string'); // For casting if needed
            $table->timestamps();
            
            $table->unique(['instance_id', 'key']);
        });

        Schema::create('business_process_artifacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instance_id')->constrained('business_process_instances')->cascadeOnDelete();
            $table->foreignId('step_instance_id')->nullable()->constrained('business_process_step_instances')->nullOnDelete();
            $table->morphs('artifact'); // e.g. Task, Approval
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('business_process_triggers', function (Blueprint $table) {
            $table->id();
            $table->string('event_class')->index(); // The FQCN of the domain event
            $table->string('definition_key'); // The process to start
            $table->json('condition')->nullable(); // Optional config
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_process_triggers');
        Schema::dropIfExists('business_process_artifacts');
        Schema::dropIfExists('business_process_variables');
        Schema::dropIfExists('business_process_step_instances');
        Schema::dropIfExists('business_process_instances');
        Schema::dropIfExists('business_process_steps');
        Schema::dropIfExists('business_process_definitions');
    }
};
