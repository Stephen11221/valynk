<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Notification;

class InstitutionActivity extends Notification
{
    public const CATEGORIES = [
        'appointment' => ['Appointment', 'calendar-days', 'purple'],
        'document' => ['Document', 'file-lines', 'green'],
        'referral' => ['Referral', 'link', 'blue'],
        'message' => ['Message', 'envelope', 'orange'],
        'announcement' => ['Announcement', 'bullhorn', 'blue'],
        'system' => ['System Alert', 'triangle-exclamation', 'pink'],
    ];

    public const PREFERENCES = [
        'appointment' => 'Appointment updates', 'document' => 'Document activity',
        'referral' => 'Referral updates', 'message' => 'Conversation replies',
    ];

    public function __construct(
        public string $category,
        public string $title,
        public string $description,
        public string $url,
        public bool $important = false,
    ) {}

    public static function record(User $institution, string $category, string $title, string $description, string $url, bool $important = false): void
    {
        if ($institution->account_type === 'Institution' && ! $institution->is_admin
            && ($institution->institution_notification_preferences[$category] ?? true)) {
            $institution->notify(new self($category, $title, $description, $url, $important));
        }
    }

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array{category: string, title: string, description: string, url: string, important: bool} */
    public function toDatabase(object $notifiable): array
    {
        return [
            'category' => $this->category, 'title' => $this->title,
            'description' => $this->description, 'url' => self::localUrl($this->url), 'important' => $this->important,
        ];
    }

    private static function localUrl(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH) ?: '';
        $query = parse_url($url, PHP_URL_QUERY);

        return $path.($query ? '?'.$query : '');
    }
}
