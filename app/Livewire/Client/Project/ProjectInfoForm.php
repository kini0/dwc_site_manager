<?php

namespace App\Livewire\Client\Project;

use App\Models\Project;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Informations du projet')]
class ProjectInfoForm extends Component
{
    public Project $project;
    public int $section = 1;
    public int $totalSections = 6;

    /*
     * IMPORTANT — toutes les propriétés mappées à des colonnes nullable() en BDD
     * sont déclarées nullable ici aussi, sinon mount() plante quand le ProjectInfo
     * vient d'être créé vide (toutes ses colonnes valent null).
     */

    // Section 1 : Coordonnées du site
    public ?string $display_address = null;
    public ?string $display_phone = null;
    public ?string $display_email = null;
    public ?string $form_email = null;
    public ?array $opening_hours = null;

    // Section 2 : Activité
    public ?string $business_sector = null;
    public ?string $products_services = null;
    public ?string $business_started_on = null;
    public ?string $labels_certifications = null;
    public ?string $slogan = null;
    public ?string $affiliations = null;
    public ?string $partners = null;
    public ?string $professional_network = null;

    // Section 3 : Domaine
    public bool $has_existing_site = false;
    public ?string $existing_site_url = null;
    public ?string $existing_domain = null;
    public ?string $domain_attachment_wish = null;
    public ?bool $owns_domain = null;
    public ?string $domain_manager_email = null;
    public ?string $existing_site_credentials_encrypted = null;

    // Section 4 : Réseaux sociaux
    public ?string $social_facebook = null;
    public ?string $social_twitter = null;
    public ?string $social_linkedin = null;
    public ?string $social_instagram = null;

    // Section 5 : Design
    public ?string $color_dominant = '#0e8be9';
    public ?string $color_secondary = null;
    public ?string $color_standard = null;
    public ?string $typography_titles = null;
    public ?string $typography_body = null;
    public ?string $typography_size = null;
    public ?string $typography_color = null;
    public ?string $icon_style = null;
    public ?string $strong_points = null;
    public ?string $liked_websites = null;
    public ?string $disliked_websites = null;
    public bool $has_google_maps = false;

    // Section 6 : Mentions légales
    public ?string $insee_code = null;
    public string $legal_mentions_mode = 'template';
    public ?string $legal_mentions_text = null;

    public function mount(Project $project): void
    {
        $this->authorize('update', $project);
        $this->project = $project;

        $info = $project->info ?? $project->info()->create([]);

        foreach ($info->getAttributes() as $key => $value) {
            if (! property_exists($this, $key)) {
                continue;
            }

            // Lecture défensive : si la propriété est typée non-nullable et que
            // la BDD renvoie null, on coerce vers une valeur safe par type.
            if ($value === null) {
                $reflection = new \ReflectionProperty($this, $key);
                $type = $reflection->getType();

                if ($type instanceof \ReflectionNamedType && ! $type->allowsNull()) {
                    $value = match ($type->getName()) {
                        'string' => '',
                        'bool'   => false,
                        'int'    => 0,
                        'array'  => [],
                        default  => null,
                    };
                    if ($value === null) {
                        continue; // type non géré, on ne touche pas
                    }
                }
            }

            // Pour les colonnes booléennes en MySQL retournées comme 0/1
            if (in_array($key, ['has_existing_site', 'owns_domain', 'has_google_maps'], true)) {
                $value = $value === null ? null : (bool) $value;
            }

            // Date castée par Eloquent en Carbon — on veut une string Y-m-d pour <input type="date">
            if ($key === 'business_started_on' && $value instanceof \DateTimeInterface) {
                $value = $value->format('Y-m-d');
            }

            $this->$key = $value;
        }
    }

    public function nextSection(): void
    {
        $this->autosave();
        $this->section = min($this->section + 1, $this->totalSections);
    }

    public function previousSection(): void
    {
        $this->autosave();
        $this->section = max($this->section - 1, 1);
    }

    public function updated(): void
    {
        $this->autosave();
    }

    public function save(): void
    {
        $this->autosave();
        session()->flash('success', "Informations du projet enregistrées.");
        $this->redirect(route('client.projects.show', $this->project), navigate: true);
    }

    private function autosave(): void
    {
        $info = $this->project->info ?? $this->project->info()->create([]);
        $info->fill([
            'display_address'   => $this->display_address,
            'display_phone'     => $this->display_phone,
            'display_email'     => $this->display_email,
            'form_email'        => $this->form_email,
            'opening_hours'     => $this->opening_hours,
            'business_sector'   => $this->business_sector,
            'products_services' => $this->products_services,
            'business_started_on' => $this->business_started_on ?: null,
            'labels_certifications' => $this->labels_certifications,
            'slogan'              => $this->slogan,
            'affiliations'        => $this->affiliations,
            'partners'            => $this->partners,
            'professional_network'=> $this->professional_network,
            'has_existing_site'   => $this->has_existing_site,
            'existing_site_url'   => $this->existing_site_url,
            'existing_domain'     => $this->existing_domain,
            'domain_attachment_wish' => $this->domain_attachment_wish,
            'owns_domain'         => $this->owns_domain,
            'domain_manager_email'=> $this->domain_manager_email,
            'existing_site_credentials_encrypted' => $this->existing_site_credentials_encrypted ?: null,
            'social_facebook'     => $this->social_facebook,
            'social_twitter'      => $this->social_twitter,
            'social_linkedin'     => $this->social_linkedin,
            'social_instagram'    => $this->social_instagram,
            'color_dominant'      => $this->color_dominant,
            'color_secondary'     => $this->color_secondary,
            'color_standard'      => $this->color_standard,
            'typography_titles'   => $this->typography_titles,
            'typography_body'     => $this->typography_body,
            'typography_size'     => $this->typography_size,
            'typography_color'    => $this->typography_color,
            'icon_style'          => $this->icon_style,
            'strong_points'       => $this->strong_points,
            'liked_websites'      => $this->liked_websites,
            'disliked_websites'   => $this->disliked_websites,
            'has_google_maps'     => $this->has_google_maps,
            'insee_code'          => $this->insee_code,
            'legal_mentions_mode' => $this->legal_mentions_mode,
            'legal_mentions_text' => $this->legal_mentions_text,
        ])->save();
    }

    public function render()
    {
        return view('livewire.client.project.project-info-form');
    }
}
