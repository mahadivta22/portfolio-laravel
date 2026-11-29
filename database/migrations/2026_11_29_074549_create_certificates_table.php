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
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('issuer');
            $table->text('description')->nullable();
            $table->date('issue_date')->nullable();
            $table->string('credential_id')->nullable();
            $table->string('credential_url')->nullable();
            $table->string('certificate_image')->nullable();
            $table->string('certificate_file')->nullable(); // PDF path
            $table->string('status')->default('draft'); // 'draft', 'published'
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            // Indexes for filtering
            $table->index('status');
            $table->index('sort_order');
            $table->index('issue_date');
            $table->index('issuer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
