<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResourceNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $resourceType;

    protected $resourceId;

    protected $title;

    protected $reason;

    protected $category;

    protected $url;

    public function __construct($resourceType, $resourceId, $title, $reason, $category = null, $url = null)
    {
        $this->resourceType = $resourceType;
        $this->resourceId = $resourceId;
        $this->title = $title;
        $this->reason = $reason;
        $this->category = $category;
        $this->url = $url;
    }

    public function via($notifiable)
    {
        $preferences = $notifiable->notification_preferences ?? [];
        $types = $preferences['types'] ?? ['bulletin', 'comment', 'activity', 'file', 'post', 'article', 'opinion', 'work', 'video'];

        if (! in_array($this->resourceType, $types, true)) {
            return ['database'];
        }

        $channels = ['database'];
        if (! empty($preferences['browser_enabled'])) {
            $channels[] = 'broadcast';
        }
        if (! empty($preferences['email_enabled']) && $notifiable->email) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    private function getPayload(): array
    {
        return [
            'resource_type' => $this->resourceType,
            'resource_id' => $this->resourceId,
            'title' => $this->title,
            'reason' => $this->reason,
            'category' => $this->category,
            'url' => $this->url,
        ];
    }

    public function toDatabase($notifiable)
    {
        return $this->getPayload();
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->getPayload());
    }

    public function toMail($notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->title)
            ->line($this->reason);

        if ($this->url) {
            $mail->action('查看通知', url($this->url));
        }

        return $mail;
    }
}
