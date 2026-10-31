<?php

namespace App\Services;

use App\Models\NewsItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

class NewsItemService
{
    public const ARCHIVE_PER_PAGE = 6;

    public function __construct(private readonly MediaService $mediaService) {}

    public function archive(?string $search): LengthAwarePaginator
    {
        return NewsItem::with('author')
            ->when($search !== null, function ($query) use ($search): void {
                $pattern = "%{$search}%";
                $query->where(fn ($q) => $q
                    ->where('title', 'like', $pattern)
                    ->orWhere('excerpt', 'like', $pattern)
                    ->orWhere('body', 'like', $pattern));
            })
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(self::ARCHIVE_PER_PAGE);
    }

    public function create(array $data): NewsItem
    {
        return NewsItem::create([
            'date' => $data['date'],
            'title' => $data['title'],
            'excerpt' => $data['excerpt'],
            'image' => $data['image'] ?? null,
            'body' => $data['body'] ?? '',
            'show_image_on_full_content' => $data['showImageOnFullContent'] ?? true,
            'author_id' => $data['authorId'],
        ]);
    }

    public function update(NewsItem $newsItem, array $data): NewsItem
    {
        $newsItem->update([
            'date' => $data['date'],
            'title' => $data['title'],
            'excerpt' => $data['excerpt'],
            'image' => $data['image'] ?? null,
            'body' => $data['body'] ?? '',
            'show_image_on_full_content' => $data['showImageOnFullContent'] ?? true,
            'author_id' => $data['authorId'],
        ]);

        return $newsItem;
    }

    public function storeImage(UploadedFile $file, string $baseUrl, ?int $authorId = null): string
    {
        $path = $file->store('news', 'public');
        $url = rtrim($baseUrl, '/').'/storage/'.$path;

        $this->mediaService->record($file, $path, $url, $authorId);

        return $url;
    }
}
