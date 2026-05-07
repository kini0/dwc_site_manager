<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('project_infos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->unique()->constrained()->cascadeOnDelete();

            // Coordonnées site
            $table->text('display_address')->nullable();
            $table->string('display_phone', 30)->nullable();
            $table->string('display_email', 180)->nullable();
            $table->string('form_email', 180)->nullable();
            $table->json('opening_hours')->nullable();

            // Activité
            $table->string('business_sector', 120)->nullable();
            $table->text('products_services')->nullable();
            $table->date('business_started_on')->nullable();
            $table->text('labels_certifications')->nullable();
            $table->string('slogan', 255)->nullable();
            $table->text('affiliations')->nullable();
            $table->text('partners')->nullable();
            $table->text('professional_network')->nullable();

            // Domaine
            $table->boolean('has_existing_site')->default(false);
            $table->string('existing_site_url', 255)->nullable();
            $table->string('existing_domain', 255)->nullable();
            $table->string('domain_attachment_wish', 255)->nullable();
            $table->boolean('owns_domain')->nullable();
            $table->string('domain_manager_email', 180)->nullable();
            $table->text('existing_site_credentials_encrypted')->nullable();

            // Réseaux sociaux
            $table->string('social_facebook', 255)->nullable();
            $table->string('social_twitter', 255)->nullable();
            $table->string('social_linkedin', 255)->nullable();
            $table->string('social_instagram', 255)->nullable();

            // Design
            $table->char('color_dominant', 7)->nullable();
            $table->char('color_secondary', 7)->nullable();
            $table->char('color_standard', 7)->nullable();
            $table->string('typography_titles', 120)->nullable();
            $table->string('typography_body', 120)->nullable();
            $table->string('typography_size', 40)->nullable();
            $table->char('typography_color', 7)->nullable();
            $table->string('icon_style', 60)->nullable();
            $table->text('strong_points')->nullable();
            $table->text('liked_websites')->nullable();
            $table->text('disliked_websites')->nullable();
            $table->boolean('has_google_maps')->default(false);

            // Légal
            $table->string('insee_code', 10)->nullable();
            $table->string('legal_mentions_mode', 20)->default('template'); // template, custom
            $table->longText('legal_mentions_text')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_infos');
    }
};
