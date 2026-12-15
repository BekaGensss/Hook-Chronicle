<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('target_url')->nullable();
            $table->enum('mode', ['capture_only', 'proxy_forward'])->default('capture_only');
            $table->boolean('is_active')->default(true);
            $table->longText('baseline_schema_json')->nullable();
            $table->timestamps();
        });

        Schema::create('webhook_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->uuid('request_uuid')->unique();
            $table->string('method', 16);
            $table->string('path');
            $table->json('query_params_json')->nullable();
            $table->json('headers_json');
            $table->longText('body_raw')->nullable();
            $table->json('body_json')->nullable();
            $table->string('content_type')->nullable();
            $table->string('source_ip', 45)->nullable();
            $table->boolean('has_schema_drift')->default(false);
            $table->json('schema_drift_details_json')->nullable();
            $table->timestamp('received_at', 3)->useCurrent();
        });

        Schema::create('replay_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('webhook_event_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_original')->default(false);
            $table->string('target_url');
            $table->string('request_method', 16);
            $table->json('request_headers_json');
            $table->longText('request_body_raw')->nullable();
            $table->integer('response_status')->nullable();
            $table->json('response_headers_json')->nullable();
            $table->longText('response_body_raw')->nullable();
            $table->float('latency_ms')->nullable();
            $table->text('error_message')->nullable();
            $table->text('diagnostic_hint')->nullable();
            $table->timestamp('executed_at', 3)->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('replay_runs');
        Schema::dropIfExists('webhook_events');
        Schema::dropIfExists('projects');
    }
};
