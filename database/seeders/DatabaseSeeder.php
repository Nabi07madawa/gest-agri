<?php

namespace Database\Seeders;

use App\Models\Cooperative;
use App\Models\Distribution;
use App\Models\Finance;
use App\Models\Intrant;
use App\Models\Parcelle;
use App\Models\Partenaire;
use App\Models\Producteur;
use App\Models\Production;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Utilisateurs
        $admin = User::create([
            'name' => 'Administrateur',
            'email' => 'admin@gestagri.ci',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Coopératives
        $coops = [
            ['nom' => 'COOPAGA', 'siege' => 'Abidjan', 'telephone' => '+225 0101010101', 'responsable' => 'Kouadio Jean'],
            ['nom' => 'SOCOOP-CI', 'siege' => 'San-Pédro', 'telephone' => '+225 0202020202', 'responsable' => 'Bamba Moussa'],
            ['nom' => 'COOPAB', 'siege' => 'Daloa', 'telephone' => '+225 0303030303', 'responsable' => 'Tra Bi Pierre'],
            ['nom' => 'COPROCIG', 'siege' => 'Gagnoa', 'telephone' => '+225 0404040404', 'responsable' => 'Yao Eugène'],
            ['nom' => 'ECOOKIM', 'siege' => 'Divo', 'telephone' => '+225 0505050505', 'responsable' => 'Koné Ibrahim'],
        ];
        foreach ($coops as $coop) {
            Cooperative::create($coop);
        }

        // Partenaires
        $partenaires = [
            ['nom' => 'CNRA', 'type' => 'CNRA', 'telephone' => '+225 2722441465', 'email' => 'info@cnra.ci', 'adresse' => 'Abidjan'],
            ['nom' => 'FIRCA', 'type' => 'FIRCA', 'telephone' => '+225 2722524530', 'email' => 'contact@firca.ci', 'adresse' => 'Abidjan'],
            ['nom' => 'ANADER', 'type' => 'ANADER', 'telephone' => '+225 2722443000', 'email' => 'info@anader.ci', 'adresse' => 'Abidjan'],
            ['nom' => 'AIS Plants', 'type' => 'AIS Plants', 'telephone' => '+225 0707070707', 'email' => 'contact@aisplants.ci', 'adresse' => 'San-Pédro'],
            ['nom' => 'Engrais du Sud', 'type' => 'Fournisseur engrais', 'telephone' => '+225 0808080808', 'email' => 'info@engraissud.ci', 'adresse' => 'Abidjan'],
            ['nom' => 'AgroInput CI', 'type' => 'Fournisseur engrais', 'telephone' => '+225 0909090909', 'email' => 'contact@agroinput.ci', 'adresse' => 'Bouaké'],
        ];
        foreach ($partenaires as $p) {
            Partenaire::create($p);
        }

        // Prénoms féminins pour déterminer le genre
        $prenomsFeminins = ['Aminata', 'Fatou', 'Awa', 'Marie', 'Christelle', 'Adjoua', 'Mariam', 'Hortense', 'Assata', 'Rachelle'];

        // Producteurs
        $noms = ['Koné', 'Bamba', 'Ouattara', 'Coulibaly', 'Traoré', 'Yao', 'Kouadio', 'Aké', 'Diallo', 'Touré',
                 'Koffi', 'N\'Guessan', 'Aka', 'Dembélé', 'Soro', 'Gnamba', 'Tra Bi', 'Brou', 'Dje', 'Zadi'];
        $prenoms = ['Mamadou', 'Aminata', 'Ibrahim', 'Fatou', 'Moussa', 'Awa', 'Sékou', 'Marie', 'Abdoulaye', 'Christelle',
                    'Kouamé', 'Adjoua', 'Yves', 'Mariam', 'Jean', 'Hortense', 'Paul', 'Assata', 'Olivier', 'Rachelle'];
        $villes = ['Daloa', 'San-Pédro', 'Gagnoa', 'Divo', 'Soubré', 'Man', 'Abengourou', 'Agboville', 'Duekoué', 'Issia'];

        $producteurs = [];
        for ($i = 0; $i < 20; $i++) {
            $prenom = $prenoms[$i];
            $genre = in_array($prenom, $prenomsFeminins) ? 'Femme' : 'Homme';

            $producteurs[] = Producteur::create([
                'nom' => $noms[$i],
                'prenom' => $prenom,
                'telephone' => '+225 07' . str_pad(rand(10000000, 99999999), 8, '0', STR_PAD_LEFT),
                'email' => strtolower($prenom) . '.' . strtolower(str_replace("'", '', $noms[$i])) . '@email.ci',
                'adresse' => $villes[array_rand($villes)],
                'cooperative_id' => rand(1, 5),
                'genre' => $genre,
                'statut' => 'Actif',
                'date_naissance' => now()->subYears(rand(25, 60))->subDays(rand(0, 365)),
                'numero_cni' => 'CI' . str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT),
            ]);
        }

        // Compte lecteur associé au premier producteur
        User::create([
            'name' => 'Koné Mamadou',
            'email' => 'mamadou.kone@email.ci',
            'password' => Hash::make('password'),
            'role' => 'lecteur',
            'producteur_id' => $producteurs[0]->id,
        ]);

        // Compte producteur portail
        User::create([
            'name' => 'Bamba Aminata',
            'email' => 'aminata.bamba@email.ci',
            'password' => Hash::make('password'),
            'role' => 'lecteur',
            'producteur_id' => $producteurs[1]->id,
        ]);

        // Parcelles
        $cultures = ['Cacao', 'Café', 'Hévéa', 'Palmier à huile', 'Anacarde'];
        $localites = ['Méagui', 'Gabiadji', 'Sassandra', 'Buyo', 'Taabo', 'Lakota', 'Oumé', 'Zuénoula', 'Vavoua', 'Bonon'];

        for ($i = 0; $i < 30; $i++) {
            Parcelle::create([
                'code' => 'P-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'superficie' => rand(1, 25) + (rand(0, 9) / 10),
                'localisation' => $localites[array_rand($localites)],
                'culture' => $cultures[array_rand($cultures)],
                'producteur_id' => rand(1, 20),
            ]);
        }

        // Intrants (certains avec stock bas pour tester notifications)
        $intrants = [
            ['nom' => 'NPK 0-23-19', 'type' => 'Engrais', 'quantite' => 500, 'unite' => 'kg', 'prix_unitaire' => 350, 'partenaire_id' => 5],
            ['nom' => 'Urée 46%', 'type' => 'Engrais', 'quantite' => 300, 'unite' => 'kg', 'prix_unitaire' => 400, 'partenaire_id' => 5],
            ['nom' => 'KCL 60%', 'type' => 'Engrais', 'quantite' => 8, 'unite' => 'kg', 'prix_unitaire' => 380, 'partenaire_id' => 6],
            ['nom' => 'Glyphosate', 'type' => 'Herbicide', 'quantite' => 5, 'unite' => 'L', 'prix_unitaire' => 5000, 'partenaire_id' => 6],
            ['nom' => 'Banko Plus', 'type' => 'Pesticide', 'quantite' => 0, 'unite' => 'L', 'prix_unitaire' => 8500, 'partenaire_id' => 5],
            ['nom' => 'Actara', 'type' => 'Pesticide', 'quantite' => 50, 'unite' => 'kg', 'prix_unitaire' => 12000, 'partenaire_id' => 6],
            ['nom' => 'Semences cacao Mercedes', 'type' => 'Semence', 'quantite' => 1000, 'unite' => 'plants', 'prix_unitaire' => 150, 'partenaire_id' => 4],
            ['nom' => 'Semences café Robusta', 'type' => 'Semence', 'quantite' => 3, 'unite' => 'plants', 'prix_unitaire' => 200, 'partenaire_id' => 4],
        ];
        foreach ($intrants as $intrant) {
            Intrant::create($intrant);
        }

        // Productions
        $campagnes = ['2025/2026', '2026/2027'];
        for ($i = 0; $i < 40; $i++) {
            Production::create([
                'parcelle_id' => rand(1, 30),
                'campagne' => $campagnes[array_rand($campagnes)],
                'quantite' => rand(200, 3000),
                'unite' => 'kg',
                'date_recolte' => '2026-' . str_pad(rand(1, 7), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT),
            ]);
        }

        // Finances
        $typesDepenses = ['Achat engrais', 'Main d\'oeuvre', 'Transport', 'Équipement', 'Traitement phytosanitaire'];
        $typesRevenus = ['Vente cacao', 'Vente café', 'Vente hévéa', 'Prime qualité', 'Subvention FIRCA'];

        for ($i = 0; $i < 30; $i++) {
            $isRevenu = rand(0, 1);
            Finance::create([
                'parcelle_id' => rand(1, 30),
                'campagne' => $campagnes[array_rand($campagnes)],
                'type' => $isRevenu ? 'Revenu' : 'Dépense',
                'description' => $isRevenu ? $typesRevenus[array_rand($typesRevenus)] : $typesDepenses[array_rand($typesDepenses)],
                'montant' => $isRevenu ? rand(100000, 2000000) : rand(10000, 500000),
                'date_operation' => '2026-' . str_pad(rand(1, 7), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT),
            ]);
        }

        // Distributions
        for ($i = 0; $i < 25; $i++) {
            Distribution::create([
                'intrant_id' => rand(1, 8),
                'producteur_id' => rand(1, 20),
                'quantite' => rand(5, 50),
                'date_distribution' => '2026-' . str_pad(rand(1, 7), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT),
                'campagne' => $campagnes[array_rand($campagnes)],
                'observations' => ['Distribution campagne principale', 'Complément fertilisation', 'Traitement préventif', null][array_rand([0, 1, 2, 3])],
            ]);
        }
    }
}
