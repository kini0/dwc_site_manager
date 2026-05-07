<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('pages')->nullOnDelete();
            $table->string('name', 180);
            $table->string('slug', 180);
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_in_main_menu')->default(true);
            $table->boolean('is_in_footer_menu')->default(false);
            $table->string('meta_description', 255)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['project_id', 'slug']);
            $table->index(['project_id', 'parent_id', 'position']);
        });

        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->string('title', 180);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'position']);
        });

        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->string('type', 20)->index(); // text, image, gallery, video, embed
            $table->string('title', 255)->nullable();
            $table->string('subtitle', 255)->nullable();
            $table->longText('body')->nullable();
            $table->string('caption', 255)->nullable();
            $table->text('note')->nullable();
            $table->json('metadata_json')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['page_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contents');
        Schema::dropIfExists('slides');
        Schema::dropIfExists('pages');
    }
};
