<?php

namespace App\Services;

use App\Models\Page;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class SiteStructureService
{
    /**
     * Crée l'arborescence par défaut pour un projet selon son type.
     */
    public function bootstrapDefaultStructure(Project $project): void
    {
        $defaults = match ($project->type?->code) {
            'ecommerce' => [
                ['name' => 'Accueil',       'children' => []],
                ['name' => 'Boutique',      'children' => [['name' => 'Catégories'], ['name' => 'Promotions']]],
                ['name' => 'Compte client', 'children' => []],
                ['name' => 'À propos',      'children' => []],
                ['name' => 'Contact',       'children' => []],
            ],
            'sur_mesure' => [
                ['name' => 'Accueil', 'children' => []],
                ['name' => 'Contact', 'children' => []],
            ],
            default => [
                ['name' => 'Accueil',          'children' => []],
                ['name' => 'Qui sommes-nous',  'children' => []],
                ['name' => 'Notre activité',   'children' => []],
                ['name' => 'Nos réalisations', 'children' => []],
                ['name' => 'Contact',          'children' => []],
            ],
        };

        DB::transaction(function () use ($project, $defaults) {
            $position = 0;
            foreach ($defaults as $page) {
                $parent = Page::create([
                    'project_id'      => $project->id,
                    'name'            => $page['name'],
                    'position'        => $position++,
                    'is_in_main_menu' => true,
                    'status'          => 'draft',
                ]);

                $childPos = 0;
                foreach ($page['children'] ?? [] as $child) {
                    Page::create([
                        'project_id'      => $project->id,
                        'parent_id'       => $parent->id,
                        'name'            => $child['name'],
                        'position'        => $childPos++,
                        'is_in_main_menu' => true,
                        'status'          => 'draft',
                    ]);
                }
            }
        });
    }

    /**
     * Réordonne les pages depuis un payload JSON [{id, parent_id, position}]
     */
    public function reorder(Project $project, array $payload): void
    {
        DB::transaction(function () use ($project, $payload) {
            foreach ($payload as $item) {
                Page::where('project_id', $project->id)
                    ->where('id', $item['id'])
                    ->update([
                        'parent_id' => $item['parent_id'] ?? null,
                        'position'  => $item['position'] ?? 0,
                    ]);
            }
        });
    }

    /**
     * Construit un arbre lisible pour la vue.
     */
    public function tree(Project $project): array
    {
        $all = $project->pages()->get();
        $byParent = $all->groupBy('parent_id');

        $build = function ($parentId) use (&$build, $byParent) {
            return ($byParent->get($parentId) ?? collect())
                ->map(fn ($p) => [
                    'id'       => $p->id,
                    'name'     => $p->name,
                    'slug'     => $p->slug,
                    'status'   => $p->status,
                    'position' => $p->position,
                    'children' => $build($p->id),
                ])->values()->all();
        };

        return $build(null);
    }
}
