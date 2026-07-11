<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('reference_number')->unique();
            $table->string('full_name');
            $table->string('company_name')->nullable();
            $table->string('phone');
            $table->string('whatsapp')->nullable();
            $table->string('email');
            $table->string('project_type')->nullable();
            $table->string('project_status_type')->nullable();
            $table->longText('idea_description');
            $table->text('required_features')->nullable();
            $table->string('user_types')->nullable();
            $table->string('expected_users')->nullable();
            $table->boolean('has_design')->default(false);
            $table->boolean('has_domain')->default(false);
            $table->boolean('has_hosting')->default(false);
            $table->string('server_type')->nullable();
            $table->string('budget')->nullable();
            $table->string('timeline')->nullable();
            $table->string('preferred_contact')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('status')->default('new');
            $table->boolean('is_important')->default(false);
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('privacy_accepted')->default(false);
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_requests');
    }
};
