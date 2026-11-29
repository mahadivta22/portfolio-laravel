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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('category')->default('Web Application');
            $table->json('technologies')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('github_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('project_date')->nullable();
            $table->string('role')->nullable();
            $table->boolean('featured')->default(false);
            $table->string('status')->default('draft'); // 'draft', 'published'
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            // Indexes for fast querying & filtering
            $table->index('category');
            $table->index('featured');
            $table->index('status');
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
