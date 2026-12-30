<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Demandes de MAAM du 30/12/2026, appliquées au contenu déjà en ligne (sans effet sur une base vide). */
return new class extends Migration
{
    public function up(): void
    {
        // Masqué et non supprimé : MAAM pourra republier la fiche dans l'admin
        DB::table('services')->where('slug', 'etudes-de-structures-neuves')->update(['est_publie' => false]);

        DB::table('pages')->where('cle', 'nos-services')->update(['seo_description' => DB::raw(
            "REPLACE(seo_description, 'capacité structurelle, renforcement et études de structures neuves, à Dakar', 'capacité structurelle et renforcement de bâtiments existants, à Dakar')"
        )]);

        $page = DB::table('pages')->where('cle', 'mentions-legales')->first();
        if ($page) {
            $contenu = json_decode($page->contenu, true);
            $contenu['html'] = str_replace(
                '<br>Yoff Cité Biagui, Dakar, Sénégal<br>E-mail :',
                '<br>Siège : Hann Maristes 1/B, villa n° F/6/A, Dakar, Sénégal<br>Bureau : Yoff Cité Biagui, Dakar, Sénégal<br>NINEA : 011165489<br>RCCM : SN.DKR.2024.A.16152<br>E-mail :',
                $contenu['html'] ?? '',
            );
            DB::table('pages')->where('id', $page->id)->update(['contenu' => json_encode($contenu, JSON_UNESCAPED_UNICODE)]);
        }
    }

    public function down(): void
    {
        DB::table('services')->where('slug', 'etudes-de-structures-neuves')->update(['est_publie' => true]);
    }
};
