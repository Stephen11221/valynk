<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Notification;

class ProviderActivity extends Notification
{
    public const CATEGORIES = [
        'opportunity' => 'Opportunities', 'match' => 'Matches', 'message' => 'Messages',
        'payment' => 'Payments', 'compliance' => 'Compliance', 'system' => 'System',
    ];

    public function __construct(
        private string $category,
        private string $title,
        private string $url,
    ) {}

    /** @return list<string> */
    public function via(User $user): array
    {
        return ['database'];
    }

    /** @return array{category: string, title: string, url: string} */
    public function toArray(User $user): array
    {
        return ['category' => $this->category, 'title' => $this->title, 'url' => $this->url];
    }
}
