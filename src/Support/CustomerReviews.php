<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

final class CustomerReviews
{
    private function path(bool $published): string
    {
        return storage_path('app/private/customer-reviews/'.($published ? 'published' : 'pending'));
    }

    public function add(array $review): void
    {
        $path = $this->path(false);
        File::ensureDirectoryExists($path);
        $review['id'] = (string) Str::ulid();
        $review['submitted_at'] = now()->toIso8601String();
        File::replace($path.'/'.$review['id'].'.json', json_encode($review, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
    }

    public function files(bool $published): array
    {
        $files = glob($this->path($published).'/*.json') ?: [];
        rsort($files, SORT_STRING);

        return $files;
    }

    public function read(array $files): array
    {
        $reviews = [];

        foreach ($files as $file) {
            $contents = @file_get_contents($file);
            $review = $contents === false ? null : json_decode($contents, true);
            if (is_array($review)) {
                $reviews[] = $review;
            }
        }

        return $reviews;
    }

    public function move(string $id, bool $publish): bool
    {
        if (! preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $id)) {
            return false;
        }

        $destination = $this->path($publish);
        File::ensureDirectoryExists($destination);

        // Both folders live on one volume so readers never see a partially written review.
        return @rename($this->path(! $publish).'/'.$id.'.json', $destination.'/'.$id.'.json');
    }
}
