<?php

namespace App\Services;

use App\Models\EventItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EventItemService
{
    public const ARCHIVE_PER_PAGE = 6;

    public function archive(?string $search): LengthAwarePaginator
    {
        return EventItem::with('author')
            ->when($search !== null, function ($query) use ($search): void {
                $pattern = "%{$search}%";
                $query->where(fn ($q) => $q
                    ->where('title', 'like', $pattern)
                    ->orWhere('description', 'like', $pattern)
                    ->orWhere('body', 'like', $pattern));
            })
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->paginate(self::ARCHIVE_PER_PAGE);
    }

    public function create(array $data): EventItem
    {
        return EventItem::create([
            'date' => $data['date'],
            'time' => $data['time'],
            'title' => $data['title'],
            'description' => $data['description'],
            'body' => $data['body'] ?? '',
            'author_id' => $data['authorId'],
        ]);
    }

    public function update(EventItem $eventItem, array $data): EventItem
    {
        $eventItem->update([
            'date' => $data['date'],
            'time' => $data['time'],
            'title' => $data['title'],
            'description' => $data['description'],
            'body' => $data['body'] ?? '',
            'author_id' => $data['authorId'],
        ]);

        return $eventItem;
    }
}
