<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Contenu initial du site : textes officiels fournis par MAAM
 * (« MAAM INGÉNIERIE — Textes du site internet », 11/12/2026).
 * Idempotent : ne remplace pas un contenu déjà modifié dans l'admin.
 */
class ContenuSiteSeeder extends Seeder
{
    public function run(): void
    {
        $this->copierPhotos();

        if (! SiteSetting::query()->exists()) {
            SiteSetting::create([
                'adresse' => 'Yoff Cité Biagui, Dakar, Sénégal',
                'carte_recherche' => 'Yoff Cité Biagui, Dakar, Sénégal',
                'fondatrice_nom' => 'Ndella Diakhaté Mbodji',
                'fondatrice_titre' => 'Ingénieure structure, gérante',
                'seo_titre_defaut' => 'MAAM INGÉNIERIE, bureau d’études structures à Dakar',
                'seo_description_defaut' => 'Bureau d’études structures spécialisé dans la réhabilitation des bâtiments existants à Dakar : diagnostic structurel, restructuration, surélévation, capacité et renforcement, partout au Sénégal.',
                'seo_image' => 'site/sn-saint-louis-ruine-1600.webp',
            ]);
        }

        foreach ($this->pages() as $page) {
            Page::query()->firstOrCreate(['cle' => $page['cle']], $page);
        }

        foreach ($this->services() as $i => $service) {
            Service::query()->firstOrCreate(['slug' => $service['slug']], $service + ['ordre' => $i + 1]);
        }
    }

    /** Copie les photos d'illustration livrées avec le projet dans le disque public (modifiables ensuite dans l'admin). */
    private function copierPhotos(): void
    {
        foreach (File::glob(public_path('images/photos/*.webp')) as $fichier) {
            $cible = 'site/'.basename($fichier);
            if (! Storage::disk('public')->exists($cible)) {
                Storage::disk('public')->put($cible, File::get($fichier));
            }
        }
    }

    private function pages(): array
    {
        return [
            [
                'cle' => 'accueil',
                'nom' => 'Accueil',
                'titre' => 'Vos bâtiments existants, évalués et renforcés en toute sécurité',
                'sous_titre' => 'MAAM INGÉNIERIE est un bureau d’études structures spécialisé dans la réhabilitation, à Dakar.',
                'image' => 'site/sn-saint-louis-ruine-1600.webp',
                'seo_titre' => 'Bureau d’études structure à Dakar, réhabilitation de bâtiments au Sénégal',
                'seo_description' => 'MAAM INGÉNIERIE, bureau d’études structures spécialisé dans la réhabilitation des bâtiments existants à Dakar : diagnostic structurel, restructuration, surélévation, renforcement.',
                'contenu' => [
                    'hero_alt' => 'Bâtiment ancien en ruine dans le centre historique de Saint-Louis',
                    'expertise' => [
                        'image_alt' => 'Mur en maçonnerie fissuré d’une maison abandonnée',
                        'titre' => 'Vous avez un projet sur un bâtiment existant ?',
                        'texte' => 'Des fissures apparaissent, vous voulez ouvrir un mur porteur, ajouter un étage ou changer l’usage d’un local ? Avant d’engager des travaux, il faut savoir ce que la structure peut supporter. MAAM vous apporte une réponse technique claire, écrite et justifiée.',
                        'image' => 'site/sn-maison-abandonnee-1600.webp',
                    ],
                    'services' => [
                        'titre' => 'Nos services',
                    ],
                    'rehabilitation' => [
                        'afficher' => true,
                        'surtitre' => 'Réhabilitation',
                        'titre' => 'Évaluer, conforter et transformer l’existant',
                        'texte' => 'Un bâtiment vit et se transforme : un étage en plus, un mur ouvert, un nouvel usage. Chaque transformation pose la même question : la structure peut-elle le supporter ?',
                        'avant' => 'site/avant-corvin-1600.webp',
                        'pendant' => 'site/pendant-corvin-1600.webp',
                        'apres' => 'site/apres-corvin-2-1600.webp',
                        'legende' => 'Photographies d’illustration (Wikimedia Commons) : un même bâtiment avant, pendant et après sa réhabilitation, puis du bâti ancien au Sénégal. Elles ne présentent pas des missions de MAAM INGÉNIERIE.',
                        'galerie_titre' => 'Le bâti ancien au Sénégal',
                        'galerie' => [
                            ['image' => 'site/sn-popenguine-ruines-1600.webp', 'legende' => 'Ruines de l’époque coloniale, Popenguine'],
                            ['image' => 'site/sn-ngor-ruine-1600.webp', 'legende' => 'Murs en ruine, île de Ngor (Dakar)'],
                            ['image' => 'site/sn-saint-louis-chantier-1600.webp', 'legende' => 'Chantier dans le centre ancien, Saint-Louis'],
                            ['image' => 'site/sn-saint-louis-architecture-1600.webp', 'legende' => 'Façades anciennes entretenues, Saint-Louis'],
                        ],
                    ],
                    'pourquoi' => [
                        'titre' => 'Pourquoi MAAM',
                        'items' => [
                            ['titre' => 'Une spécialiste de l’existant', 'texte' => 'Plus de 14 ans en bureau d’études, consacrés en grande partie aux bâtiments existants.'],
                            ['titre' => 'Des réponses écrites et justifiées', 'texte' => 'Chaque mission donne lieu à un rapport clair, avec ses hypothèses et ses limites.'],
                            ['titre' => 'Un périmètre annoncé dès le devis', 'texte' => 'Vous savez ce qui est inclus, ce qui ne l’est pas, et le délai.'],
                        ],
                    ],
                    'fondatrice' => [
                        'titre' => 'La fondatrice',
                        'texte' => 'Ndella Diakhaté Mbodji, ingénieure structure, a fondé MAAM INGÉNIERIE pour mettre au service des projets sénégalais son expérience des structures existantes : béton armé, maçonnerie ancienne et métal.',
                    ],
                    'bandeau' => [
                        'titre' => 'Un doute sur votre structure ?',
                        'texte' => 'Envoyez-nous quelques photos, nous vous répondons.',
                    ],
                ],
            ],
            [
                'cle' => 'qui-sommes-nous',
                'nom' => 'Qui sommes-nous',
                'titre' => 'Un bureau d’études dédié aux structures existantes',
                'sous_titre' => 'Rigueur technique, réponses claires, périmètre annoncé.',
                'image' => 'site/sn-saint-louis-architecture-2-1600.webp',
                'seo_titre' => 'Qui sommes-nous : bureau d’études structures à Dakar',
                'seo_description' => 'MAAM INGÉNIERIE, fondé par Ndella Diakhaté Mbodji, ingénieure structure : un bureau d’études dédié aux structures existantes, à Dakar et dans tout le Sénégal.',
                'contenu' => [
                    'mission' => [
                        'titre' => 'Notre mission',
                        'accroche' => 'Évaluer, conforter et transformer les bâtiments existants en toute sécurité.',
                        'texte' => 'Un bâtiment vit et se transforme : un étage en plus, un mur ouvert, un nouvel usage. Chaque transformation pose la même question : la structure peut-elle le supporter ? MAAM INGÉNIERIE y répond par des études rigoureuses et des livrables compréhensibles.',
                    ],
                    'fondatrice' => [
                        'titre' => 'La fondatrice',
                        'texte' => 'Ndella Diakhaté Mbodji est ingénieure structure. Depuis 2012, elle exerce en bureau d’études, principalement sur des bâtiments existants : diagnostic, restructuration, surélévation et renforcement de structures en béton armé, en maçonnerie ancienne et en métal. Elle a fondé MAAM INGÉNIERIE à Dakar pour proposer cette expertise aux propriétaires, promoteurs, architectes et entreprises.',
                    ],
                    'methode' => [
                        'titre' => 'Notre méthode',
                        'etapes' => [
                            ['texte' => 'Écouter et qualifier votre besoin avant tout devis.'],
                            ['texte' => 'Annoncer le périmètre : ce qui est inclus, ce qui ne l’est pas, le délai.'],
                            ['texte' => 'Observer et analyser l’ouvrage, les documents disponibles et les désordres.'],
                            ['texte' => 'Remettre un rapport écrit, daté et justifié, puis en expliquer les conclusions.'],
                        ],
                    ],
                    'valeurs' => [
                        'titre' => 'Nos valeurs',
                        'items' => [
                            ['titre' => 'Rigueur', 'texte' => 'Des hypothèses écrites, des conclusions justifiées.'],
                            ['titre' => 'Transparence', 'texte' => 'Nous disons ce que l’étude permet de conclure, et ce qu’elle ne permet pas.'],
                            ['titre' => 'Clarté', 'texte' => 'Des rapports lisibles par un non-spécialiste.'],
                        ],
                    ],
                    'zone' => [
                        'titre' => 'Zone d’intervention',
                        'texte' => 'Tout le Sénégal, depuis Dakar, y compris Saint-Louis et son bâti ancien. Les déplacements hors de Dakar sont précisés dans le devis.',
                    ],
                ],
            ],
            [
                'cle' => 'nos-services',
                'nom' => 'Nos services',
                'titre' => 'Nos services',
                'sous_titre' => 'Des études structurelles adaptées à chaque étape de la vie de votre bâtiment.',
                'image' => 'site/echafaudage-tyntesfield-1600.webp',
                'seo_titre' => 'Nos services : diagnostic, restructuration, surélévation, renforcement',
                'seo_description' => 'Diagnostic structurel, restructuration, surélévation et extension, capacité structurelle, renforcement et études de structures neuves, à Dakar et au Sénégal.',
                'contenu' => [
                    'introduction' => 'Chaque mission commence par un échange pour comprendre votre besoin. Nous vous proposons ensuite un devis qui précise le périmètre, les livrables, les limites et le délai. Pas de mauvaise surprise.',
                    'phrase_bas' => 'Vous ne savez pas quel service choisir ? Décrivez-nous votre situation, nous vous orientons.',
                ],
            ],
            [
                'cle' => 'demander-un-avis',
                'nom' => 'Demander un avis',
                'titre' => 'Parlons de votre projet',
                'sous_titre' => 'Décrivez votre situation et joignez quelques photos : nous revenons vers vous pour comprendre votre besoin et vous proposer un devis.',
                'image' => null,
                'seo_titre' => 'Demander un avis structurel à Dakar',
                'seo_description' => 'Décrivez votre situation et joignez jusqu’à cinq photos : MAAM INGÉNIERIE revient vers vous pour comprendre votre besoin et vous proposer un devis.',
                'contenu' => [
                    'processus' => [
                        ['titre' => 'Vous décrivez votre situation', 'texte' => 'Le formulaire et quelques photos suffisent pour commencer.'],
                        ['titre' => 'Nous revenons vers vous', 'texte' => 'Pour comprendre votre besoin.'],
                        ['titre' => 'Vous recevez un devis', 'texte' => 'Il précise le périmètre, les livrables, les limites et le délai.'],
                    ],
                    'message_succes' => 'Merci, votre demande a bien été reçue. Nous revenons vers vous rapidement.',
                    'mention' => 'Vos informations servent uniquement à répondre à votre demande.',
                    'joindre_titre' => 'Nous joindre directement',
                ],
            ],
            [
                'cle' => 'mentions-legales',
                'nom' => 'Mentions légales',
                'titre' => 'Mentions légales',
                'sous_titre' => null,
                'seo_titre' => 'Mentions légales',
                'seo_description' => 'Mentions légales du site de MAAM INGÉNIERIE.',
                'contenu' => ['html' => $this->mentionsLegales()],
            ],
            [
                'cle' => 'politique-de-confidentialite',
                'nom' => 'Politique de confidentialité',
                'titre' => 'Politique de confidentialité',
                'sous_titre' => null,
                'seo_titre' => 'Politique de confidentialité',
                'seo_description' => 'Comment MAAM INGÉNIERIE traite les données personnelles transmises par le site.',
                'contenu' => ['html' => $this->confidentialite()],
            ],
        ];
    }

    private function services(): array
    {
        return [
            [
                'slug' => 'diagnostic-structurel',
                'titre' => 'Diagnostic structurel',
                'resume' => 'Comprendre l’état de votre bâtiment et l’origine des désordres.',
                'sous_titre' => 'Comprendre l’état de votre bâtiment avant de décider.',
                'quand' => 'Fissures, déformations, infiltrations, béton éclaté ou armatures visibles ; achat d’un bâtiment ancien ; inquiétude des occupants.',
                'etapes_titre' => 'Deux niveaux d’intervention',
                'etapes' => [
                    ['titre' => 'Avis structurel préliminaire', 'texte' => 'Une visite de l’ouvrage et l’examen des documents disponibles pour relever les désordres et vous orienter rapidement.', 'livrable' => 'Un rapport avec relevé photographique et premières recommandations.'],
                    ['titre' => 'Diagnostic structurel', 'texte' => 'Une analyse approfondie du fonctionnement de la structure, avec des relevés ciblés et des vérifications lorsque les données le permettent.', 'livrable' => 'Un rapport de diagnostic, l’analyse des désordres et des recommandations.'],
                ],
                'bon_a_savoir' => 'L’avis préliminaire est limité aux parties visibles et accessibles. Si les données ne suffisent pas à conclure, nous vous le disons et nous vous recommandons les investigations complémentaires utiles.',
                'image' => 'site/sn-ruines-coloniales-1600.webp',
                'icone' => 'fissure',
                'est_principal' => true,
                'seo_titre' => 'Diagnostic structurel à Dakar et au Sénégal',
                'seo_description' => 'Fissures, béton éclaté, armatures visibles, achat d’un bâtiment ancien : avis structurel préliminaire ou diagnostic structurel approfondi par MAAM INGÉNIERIE.',
            ],
            [
                'slug' => 'restructuration',
                'titre' => 'Restructuration',
                'resume' => 'Ouvrir, supprimer ou modifier un élément porteur sans risque.',
                'sous_titre' => 'Transformer votre bâtiment sans fragiliser sa structure.',
                'quand' => 'Ouvrir ou supprimer un mur porteur, créer une trémie pour un escalier ou un ascenseur, réaménager un plateau, modifier un poteau ou une poutre.',
                'etapes_titre' => 'Deux étapes',
                'etapes' => [
                    ['titre' => 'Faisabilité structurelle', 'texte' => 'Nous évaluons les conséquences de la transformation sur la structure et identifions les contraintes.', 'livrable' => 'Une note de faisabilité avec les vérifications préliminaires et les principes de solutions.'],
                    ['titre' => 'Conception et dimensionnement', 'texte' => 'Nous concevons et dimensionnons les adaptations, les éléments nouveaux et les renforcements nécessaires.', 'livrable' => 'Une note de calcul, des plans de principe et les détails structurels utiles à la conception.'],
                ],
                'bon_a_savoir' => 'La faisabilité précède la conception. Selon la connaissance de l’existant, des investigations complémentaires peuvent être nécessaires. Les plans d’exécution ne sont pas inclus.',
                'image' => 'site/interieur-degrade-1600.webp',
                'icone' => 'restructuration',
                'est_principal' => true,
                'seo_titre' => 'Restructuration : ouverture de mur porteur, trémie, Dakar',
                'seo_description' => 'Ouvrir un mur porteur, créer une trémie, modifier un poteau ou une poutre : faisabilité, conception et dimensionnement par MAAM INGÉNIERIE.',
            ],
            [
                'slug' => 'surelevation-et-extension',
                'titre' => 'Surélévation et extension',
                'resume' => 'Vérifier que l’existant peut porter un étage ou une extension.',
                'sous_titre' => 'Ajouter un étage ou agrandir, sur des bases sûres.',
                'quand' => 'Vous voulez construire un ou plusieurs étages sur un bâtiment existant, ou l’agrandir sur le côté.',
                'etapes_titre' => 'Deux étapes',
                'etapes' => [
                    ['titre' => 'Faisabilité structurelle', 'texte' => 'Nous évaluons si l’existant, y compris ses fondations, peut recevoir la surélévation ou l’extension.', 'livrable' => 'Une note de faisabilité, des scénarios et la liste des investigations nécessaires.'],
                    ['titre' => 'Conception et dimensionnement', 'texte' => 'Nous vérifions l’existant et dimensionnons la structure nouvelle, les liaisons entre l’ancien et le neuf et les renforcements nécessaires.', 'livrable' => 'Une note de calcul, des plans de principe et les détails principaux.'],
                ],
                'bon_a_savoir' => 'La faisabilité dépend des informations disponibles sur l’existant et ses fondations. Des sondages ou des essais peuvent être nécessaires avant la conception. Les plans d’exécution ne sont pas inclus.',
                'image' => 'site/sn-poteau-batiment-1600.webp',
                'icone' => 'surelevation',
                'est_principal' => true,
                'seo_titre' => 'Surélévation et extension de bâtiment au Sénégal',
                'seo_description' => 'Ajouter un étage ou agrandir : faisabilité structurelle, vérification de l’existant et des fondations, dimensionnement de la structure nouvelle.',
            ],
            [
                'slug' => 'capacite-structurelle',
                'titre' => 'Capacité structurelle',
                'resume' => 'S’assurer qu’un plancher ou une structure supporte de nouvelles charges.',
                'sous_titre' => 'Votre structure peut-elle porter ce que vous prévoyez ?',
                'quand' => 'Installer un équipement lourd (citerne, climatisation, groupe électrogène, archives), transformer un logement en bureaux ou en commerce, accueillir plus de public, créer une terrasse accessible.',
                'etapes_titre' => 'Notre intervention',
                'etapes' => [
                    ['titre' => 'Ce que nous faisons', 'texte' => 'Nous vérifions l’aptitude des éléments concernés (planchers, poutres, poteaux, fondations) à recevoir les nouvelles charges ou le nouvel usage.', 'livrable' => 'Une note de vérification des éléments concernés et une conclusion claire sur leur capacité, avec ses conditions ou ses réserves.'],
                ],
                'bon_a_savoir' => 'Il faut des données suffisantes sur la structure pour conclure. Si la capacité est insuffisante, l’étude du renforcement fait l’objet d’une mission distincte.',
                'image' => 'site/charpente-restauration-1600.webp',
                'icone' => 'charge',
                'est_principal' => true,
                'seo_titre' => 'Étude de capacité structurelle : nouvelles charges, nouvel usage',
                'seo_description' => 'Citerne, groupe électrogène, archives, changement d’usage : vérification de la capacité des planchers, poutres, poteaux et fondations.',
            ],
            [
                'slug' => 'renforcement-structurel',
                'titre' => 'Renforcement structurel',
                'resume' => 'Concevoir les renforcements nécessaires.',
                'sous_titre' => 'La bonne solution pour remettre votre structure à niveau.',
                'quand' => 'Un diagnostic a révélé une insuffisance, une vérification de capacité n’est pas concluante, ou un élément est dégradé.',
                'etapes_titre' => 'Notre intervention',
                'etapes' => [
                    ['titre' => 'Ce que nous faisons', 'texte' => 'Nous définissons, calculons et vérifions une solution de renforcement adaptée aux insuffisances identifiées.', 'livrable' => 'Une note de calcul, les principes de renforcement, les détails structurels nécessaires et les prescriptions techniques pour l’entreprise.'],
                ],
                'bon_a_savoir' => 'Un diagnostic et des données exploitables sont nécessaires avant de concevoir le renforcement. Les techniques spécialisées sont mises en œuvre avec un partenaire adapté. Les plans d’exécution ne sont pas inclus.',
                'image' => 'site/sn-armature-poteau-2-1600.webp',
                'icone' => 'renforcement',
                'est_principal' => true,
                'seo_titre' => 'Renforcement structurel de bâtiment à Dakar',
                'seo_description' => 'Conception et calcul de solutions de renforcement structurel adaptées aux insuffisances identifiées : note de calcul, principes, détails et prescriptions.',
            ],
            [
                'slug' => 'etudes-de-structures-neuves',
                'titre' => 'Études de structures neuves',
                'resume' => 'Concevoir la structure de vos bâtiments neufs.',
                'sous_titre' => 'La même rigueur pour vos bâtiments neufs.',
                'quand' => 'Vous construisez une villa, un immeuble ou un local d’activité en béton armé et vous avez besoin de l’étude de sa structure.',
                'etapes_titre' => 'Notre intervention',
                'etapes' => [
                    ['titre' => 'Ce que nous faisons', 'texte' => 'Nous concevons et dimensionnons la structure de votre bâtiment neuf, en coordination avec votre architecte.', 'livrable' => 'Une note de calcul et des plans de principe de la structure.'],
                ],
                'bon_a_savoir' => 'Les plans d’exécution ne sont pas inclus.',
                'image' => 'site/chantier-neuf-1600.webp',
                'icone' => 'neuf',
                'est_principal' => false,
                'seo_titre' => 'Études de structures neuves, calcul de structures au Sénégal',
                'seo_description' => 'Conception et dimensionnement de la structure de bâtiments neufs en béton armé : note de calcul et plans de principe. Plans d’exécution non inclus.',
            ],
        ];
    }

    private function mentionsLegales(): string
    {
        return <<<'HTML'
<p><strong>Texte provisoire à faire valider avant la mise en ligne. Les éléments entre crochets sont à compléter par MAAM INGÉNIERIE.</strong></p>
<h2>Éditeur du site</h2>
<p>MAAM INGÉNIERIE, entreprise individuelle<br>Yoff Cité Biagui, Dakar, Sénégal<br>NINEA : [à compléter]<br>RCCM : [à compléter]<br>Téléphone : [à compléter]<br>E-mail : [à compléter]</p>
<h2>Directrice de la publication</h2>
<p>Ndella Diakhaté Mbodji, gérante.</p>
<h2>Hébergement</h2>
<p>[Nom de l’hébergeur, adresse et téléphone à compléter]</p>
<h2>Propriété intellectuelle</h2>
<p>Les textes, le logo et l’identité visuelle de MAAM INGÉNIERIE sont la propriété de MAAM INGÉNIERIE. Toute reproduction sans autorisation écrite est interdite.</p>
<h2>Responsabilité</h2>
<p>Les informations publiées sur ce site sont générales. Elles ne remplacent pas une étude réalisée sur votre bâtiment.</p>
HTML;
    }

    private function confidentialite(): string
    {
        return <<<'HTML'
<p><strong>Texte provisoire à faire valider avant la mise en ligne, notamment au regard de la loi sénégalaise n° 2008-12 du 25 janvier 2008 sur la protection des données à caractère personnel et des formalités auprès de la Commission de protection des données personnelles (CDP).</strong></p>
<h2>Responsable du traitement</h2>
<p>MAAM INGÉNIERIE, Yoff Cité Biagui, Dakar, Sénégal. Contact : [e-mail à compléter].</p>
<h2>Données collectées</h2>
<p>Lorsque vous envoyez une demande d’avis : nom et prénom, téléphone, e-mail, type d’ouvrage, adresse du bâtiment, motif, message et photos jointes.</p>
<h2>Finalité</h2>
<p>Vos informations servent uniquement à répondre à votre demande et, le cas échéant, à établir un devis. Elles ne sont ni vendues ni cédées.</p>
<h2>Durée de conservation</h2>
<p>[Durée à définir par MAAM INGÉNIERIE, par exemple trois ans après le dernier contact.]</p>
<h2>Destinataires</h2>
<p>Seule l’équipe de MAAM INGÉNIERIE accède à vos données. Elles sont hébergées chez [hébergeur à compléter].</p>
<h2>Vos droits</h2>
<p>Vous pouvez demander l’accès, la rectification ou la suppression de vos données, ou vous opposer à leur traitement, en écrivant à [e-mail à compléter]. Vous pouvez aussi saisir la Commission de protection des données personnelles (CDP).</p>
<h2>Cookies et mesure d’audience</h2>
<p>Le site ne dépose aucun cookie publicitaire. Un cookie technique est nécessaire au fonctionnement du formulaire. La mesure d’audience, si elle est activée, n’est chargée qu’après votre accord. La carte de localisation n’est chargée que si vous cliquez sur « Afficher la carte ».</p>
HTML;
    }
}
