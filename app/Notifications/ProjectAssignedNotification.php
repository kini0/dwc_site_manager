<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectAssignedNotification extends Notification
{
    use Queueable;

    public function __construct(public Project $project) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Nouveau projet à gérer — {$this->project->name}")
            ->greeting("Bonjour {$notifiable->first_name},")
            ->line("Un projet vous a été attribué : **{$this->project->name}**.")
            ->line("Type de projet : {$this->project->type?->label}")
            ->line("Client : {$this->project->company?->legal_name}")
            ->action('Ouvrir le projet', url(route('client.projects.show', $this->project)))
            ->line("Merci de prendre contact avec le client dans les plus brefs délais.");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'project_id'   => $this->project->id,
            'project_name' => $this->project->name,
            'message'      => "Le projet {$this->project->name} vous a été attribué.",
        ];
    }
}
