<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();

            // Announcement details
            $table->string('title');
            $table->text('message');

            // Announcement classification
            $table->string('type', 20)->default('info');
            $table->string('status', 20)->default('draft');

            // Display priority (higher number = higher priority)
            $table->unsignedSmallInteger('priority')->default(0);

            // Audience targeting
            $table->string('target_audience', 20)->default('all');
            $table->char('target_country', 2)->nullable();

            // Scheduling
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('published_at')->nullable();

            // Display settings
            $table->boolean('is_dismissible')->default(true);

            // Optional action
            $table->string('action_label')->nullable();
            $table->string('action_url', 2048)->nullable();

            // Administrative tracking
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(
                ['status', 'starts_at', 'ends_at'],
                'announcements_status_schedule_index'
            );

            $table->index(
                ['target_audience', 'target_country'],
                'announcements_audience_country_index'
            );

            $table->index('priority');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
