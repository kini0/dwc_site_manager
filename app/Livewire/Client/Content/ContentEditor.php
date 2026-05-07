<?php

namespace App\Livewire\Client\Content;

use App\Enums\ContentType;
use App\Models\Content;
use App\Models\Page;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mews\Purifier\Facades\Purifier;

#[Layout('layouts.app')]
#[Title('Édition de la page')]
class ContentEditor extends Component
{
    use WithFileUploads;

    public Page $page;
    public ?int $editingId = null;
    public string $type = 'text';
    public string $title = '';
    public ?string $subtitle = null;
    public ?string $body = '';
    public ?string $caption = null;
    public ?string $note = null;
    public $mainImage = null;
    public array $galleryImages = [];

    public function mount(Page $page): void
    {
        $this->authorize('update', $page);
        $this->page = $page->load('contents');
    }

    public function rules(): array
    {
        return [
            'type'    => ['required', 'in:text,image,gallery,video,embed'],
            'title'   => ['nullable', 'string', 'max:255'],
            'body'    => ['nullable', 'string'],
            'mainImage' => ['nullable', 'image', 'max:10240'],
            'galleryImages.*' => ['nullable', 'image', 'max:10240'],
        ];
    }

    public function edit(int $id): void
    {
        $content = Content::findOrFail($id);
        $this->authorize('update', $content->page);

        $this->editingId = $content->id;
        $this->type      = $content->type->value;
        $this->title     = $content->title ?? '';
        $this->subtitle  = $content->subtitle;
        $this->body      = $content->body;
        $this->caption   = $content->caption;
        $this->note      = $content->note;
    }

    public function save(): void
    {
        $this->validate();

        $sanitizedBody = $this->body ? Purifier::clean($this->body) : null;

        $position = $this->page->contents()->max('position') ?? -1;

        $content = Content::updateOrCreate(
            ['id' => $this->editingId],
            [
                'page_id'  => $this->page->id,
                'type'     => $this->type,
                'title'    => $this->title ?: null,
                'subtitle' => $this->subtitle,
                'body'     => $sanitizedBody,
                'caption'  => $this->caption,
                'note'     => $this->note,
                'position' => $this->editingId ? Content::find($this->editingId)?->position : ($position + 1),
            ]
        );

        if ($this->mainImage) {
            $content->clearMediaCollection('main_image');
            $content->addMedia($this->mainImage->getRealPath())
                ->usingFileName($this->mainImage->getClientOriginalName())
                ->toMediaCollection('main_image');
        }

        if (! empty($this->galleryImages)) {
            foreach ($this->galleryImages as $img) {
                $content->addMedia($img->getRealPath())
                    ->usingFileName($img->getClientOriginalName())
                    ->toMediaCollection('gallery_images');
            }
        }

        session()->flash('success', "Contenu mis à jour avec succès.");
        $this->reset(['editingId', 'title', 'subtitle', 'body', 'caption', 'note', 'mainImage', 'galleryImages']);
        $this->page->refresh();
    }

    public function delete(int $id): void
    {
        $content = Content::findOrFail($id);
        $this->authorize('update', $content->page);
        $content->delete();
        $this->page->refresh();
    }

    public function render()
    {
        return view('livewire.client.content.content-editor', [
            'contentTypes' => ContentType::cases(),
        ]);
    }
}
