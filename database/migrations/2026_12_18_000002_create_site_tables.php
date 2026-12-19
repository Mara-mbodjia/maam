<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Paramètres généraux (une seule ligne)
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('telephone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email_contact')->nullable();
            $table->string('email_reception')->nullable();
            $table->string('adresse')->default('Yoff Cité Biagui, Dakar, Sénégal');
            $table->string('carte_recherche')->default('Yoff Cité Biagui, Dakar, Sénégal');
            $table->string('linkedin_url')->nullable();
            $table->string('delai_reponse')->nullable();
            $table->string('plaquette_path')->nullable();
            $table->string('fondatrice_nom')->default('Ndella Diakhaté Mbodji');
            $table->string('fondatrice_titre')->default('Ingénieure structure, gérante');
            $table->string('fondatrice_photo')->nullable();
            $table->string('seo_titre_defaut')->nullable();
            $table->text('seo_description_defaut')->nullable();
            $table->string('seo_image')->nullable();
            $table->string('google_verification')->nullable();
            $table->string('analytics_domaine')->nullable();
            $table->string('analytics_script_url')->nullable();
            $table->text('mentions_editeur')->nullable();
            $table->timestamps();
        });

        // Pages éditables (contenu structuré en JSON selon la page)
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('cle')->unique();
            $table->string('nom');
            $table->string('titre');
            $table->text('sous_titre')->nullable();
            $table->string('image')->nullable();
            $table->json('contenu')->nullable();
            $table->string('seo_titre')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('titre');
            $table->string('resume');
            $table->string('sous_titre')->nullable();
            $table->text('introduction')->nullable();
            $table->text('quand')->nullable();
            $table->string('etapes_titre')->nullable();
            $table->json('etapes')->nullable();
            $table->json('problematiques')->nullable();
            $table->json('profils')->nullable();
            $table->text('bon_a_savoir')->nullable();
            $table->json('faq')->nullable();
            $table->string('image')->nullable();
            $table->string('icone')->default('fissure');
            $table->unsignedInteger('ordre')->default(0);
            $table->boolean('est_principal')->default(true);
            $table->boolean('est_publie')->default(true);
            $table->string('seo_titre')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
        });

        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('nom');
            $table->string('telephone');
            $table->string('email');
            $table->string('type_ouvrage');
            $table->string('adresse_batiment');
            $table->string('motif');
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->text('message');
            $table->string('statut')->default('nouvelle')->index();
            $table->text('notes_internes')->nullable();
            $table->timestamp('consentement_at')->nullable();
            $table->boolean('email_maam_envoye')->default(false);
            $table->boolean('accuse_envoye')->default(false);
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('demande_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('nom_original');
            $table->unsignedInteger('taille');
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('fichier');
            $table->string('type')->default('image');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
        Schema::dropIfExists('demande_photos');
        Schema::dropIfExists('demandes');
        Schema::dropIfExists('services');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('site_settings');
    }
};
