<?php

namespace Database\Seeders;

use App\Models\ProjectType;
use Illuminate\Database\Seeder;

class ProjectTypesSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['code' => 'vitrine', 'label' => 'Site vitrine',
             'description' => "Site informatif présentant l'activité, les services ou produits d'une entreprise.",
             'features_json' => ['has_blog' => false, 'has_products' => false, 'has_forms' => true]],
            ['code' => 'dynamique', 'label' => 'Site dynamique',
             'description' => "Site éditorial avec actualités, blog, articles dynamiques.",
             'features_json' => ['has_blog' => true, 'has_products' => false, 'has_forms' => true]],
            ['code' => 'ecommerce', 'label' => 'Site e-commerce',
             'description' => "Site marchand : catalogue, panier, paiement, gestion des commandes.",
             'features_json' => ['has_blog' => true, 'has_products' => true, 'has_cart' => true]],
            ['code' => 'sur_mesure', 'label' => 'Site sur-mesure',
             'description' => "Solution web entièrement personnalisée pour des besoins spécifiques.",
             'features_json' => ['custom' => true]],
        ];

        foreach ($types as $type) {
            ProjectType::updateOrCreate(['code' => $type['code']], $type);
        }
    }
}
