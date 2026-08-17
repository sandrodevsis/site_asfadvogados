<?php

namespace App\Support;

use App\Models\SiteModule;

final class SiteReviews
{
    /**
     * @return list<array{name: string, text: string, stars: int, is_enabled: bool}>
     */
    public static function items(SiteModule $module): array
    {
        $items = ($module->content ?? [])['reviews'] ?? [];

        if (! is_array($items)) {
            return [];
        }

        return collect($items)
            ->filter(fn (mixed $item): bool => is_array($item))
            ->map(fn (array $item): array => [
                'name' => (string) ($item['name'] ?? ''),
                'text' => (string) ($item['text'] ?? ''),
                'stars' => self::stars($item),
                'is_enabled' => self::isEnabled($item),
            ])
            ->values()
            ->all();
    }

    /**
     * @return list<array{id: int, order: int, name: string, text: string, stars: int, is_enabled: bool}>
     */
    public static function forForm(SiteModule $module): array
    {
        return collect(self::items($module))
            ->values()
            ->map(fn (array $item, int $index): array => [
                'id' => $index + 1,
                'order' => $index + 1,
                'name' => $item['name'],
                'text' => $item['text'],
                'stars' => $item['stars'],
                'is_enabled' => $item['is_enabled'],
            ])
            ->all();
    }

    /**
     * @return array{id: int, order: int, name: string, text: string, stars: int, is_enabled: bool}|null
     */
    public static function itemForForm(SiteModule $module, int $id): ?array
    {
        return collect(self::forForm($module))->firstWhere('id', $id);
    }

    /**
     * @param  array<string, mixed>  $content
     * @return array<string, mixed>
     */
    public static function forHome(array $content): array
    {
        $reviews = is_array($content['reviews'] ?? null) ? $content['reviews'] : [];
        $enabled = [];

        foreach ($reviews as $item) {
            if (! is_array($item) || ! self::isEnabled($item)) {
                continue;
            }

            $enabled[] = [
                'name' => (string) ($item['name'] ?? ''),
                'text' => (string) ($item['text'] ?? ''),
                'stars' => self::stars($item),
            ];
        }

        return [
            ...$content,
            'reviews' => $enabled,
        ];
    }

    public static function maxOrder(SiteModule $module, bool $creating): int
    {
        $count = count(self::items($module));

        return $creating ? $count + 1 : max(1, $count);
    }

    /**
     * @param  list<array{name: string, text: string, stars: int, is_enabled?: bool}>  $items
     * @param  array{name: string, text: string, stars: int, is_enabled?: bool}  $item
     * @return list<array{name: string, text: string, stars: int, is_enabled?: bool}>
     */
    public static function insertAt(array $items, array $item, int $order): array
    {
        $order = max(1, min($order, count($items) + 1));
        array_splice($items, $order - 1, 0, [$item]);

        return array_values($items);
    }

    /**
     * @param  list<array{name: string, text: string, stars: int, is_enabled: bool}>  $items
     * @return list<array{name: string, text: string, stars: int, is_enabled: bool}>
     */
    public static function moveTo(array $items, int $fromIndex, int $order): array
    {
        if (! isset($items[$fromIndex])) {
            return $items;
        }

        $item = $items[$fromIndex];
        array_splice($items, $fromIndex, 1);
        $order = max(1, min($order, count($items) + 1));
        array_splice($items, $order - 1, 0, [$item]);

        return array_values($items);
    }

    /**
     * @param  list<array{name: string, text: string, stars?: int, is_enabled?: bool}>  $items
     */
    public static function save(SiteModule $module, array $items): void
    {
        $normalized = [];

        foreach (array_values($items) as $item) {
            $normalized[] = [
                'name' => (string) ($item['name'] ?? ''),
                'text' => (string) ($item['text'] ?? ''),
                'stars' => self::stars($item),
                'is_enabled' => self::isEnabled($item),
            ];
        }

        $content = $module->content ?? [];
        $content['reviews'] = $normalized;
        $module->update(['content' => $content]);
    }

    /**
     * @param  array<string, mixed>  $item
     */
    public static function isEnabled(array $item): bool
    {
        if (! array_key_exists('is_enabled', $item)) {
            return true;
        }

        return filter_var($item['is_enabled'], FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * @param  array<string, mixed>  $item
     */
    public static function stars(array $item): int
    {
        $stars = (int) ($item['stars'] ?? 5);

        return max(1, min(5, $stars ?: 5));
    }
}
