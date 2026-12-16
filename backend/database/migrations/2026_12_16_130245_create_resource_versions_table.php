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
        Schema::create('resource_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_resource_id')
                ->constrained('knowledge_resources')
                ->cascadeOnDelete();

            $table->unsignedInteger('version_number');
            $table->string('file_path');
            $table->string('status')->default('draft');
            $table->dateTime('published_at')->nullable();

            $table->timestamps();

            $table->unique([
                'knowledge_resource_id',
                'version_number'
            ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_versions');
    }
};
