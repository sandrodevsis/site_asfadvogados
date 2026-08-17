<?php

namespace App\Support;

use App\Models\SiteModule;

final class SiteValues
{
    /**
     * @return list<array{num: string, title: string, text: string}>
     */
    public static function items(SiteModule $module): array
    {
        $items = ($module->content ?? [])['items'] ?? [];

        if (! is_array($items)) {
            return [];
        }

        return collect($items)
            ->filter(fn (mixed $item): bool => is_array($item))
            ->map(fn (array $item): array => [
                'num' => (string) ($item['num'] ?? ''),
                'title' => (string) ($item['title'] ?? ''),
                'text' => (string) ($item['text'] ?? ''),
            ])
            ->values()
            ->all();
    }

    /**
     * @return list<array{id: int, order: int, num: string, title: string, text: string}>
     */
    public static function forForm(SiteModule $module): array
    {
        return collect(self::items($module))
            ->filter(fn (mixed $item): bool => is_array($item))
            ->values()
            ->map(fn (array $item, int $index): array => [
                'id' => $index + 1,
                'order' => $index + 1,
                'num' => self::number($index),
                'title' => (string) ($item['title'] ?? ''),
                'text' => (string) ($item['text'] ?? ''),
            ])
            ->all();
    }

    /**
     * @return array{id: int, order: int, num: string, title: string, text: string}|null
     */
    public static function itemForForm(SiteModule $module, int $id): ?array
    {
        return collect(self::forForm($module))->firstWhere('id', $id);
    }

    public static function maxOrder(SiteModule $module, bool $creating): int
    {
        $count = count(self::items($module));

        return $creating ? $count + 1 : max(1, $count);
    }

    /**
     * @param  list<array{num: string, title: string, text: string}>  $items
     * @param  array{title: string, text: string}  $item
     * @return list<array{num: string, title: string, text: string}|array{title: string, text: string}>
     */
    public static function insertAt(array $items, array $item, int $order): array
    {
        $order = max(1, min($order, count($items) + 1));
        array_splice($items, $order - 1, 0, [$item]);

        return array_values($items);
    }

    /**
     * @param  list<array{num: string, title: string, text: string}>  $items
     * @return list<array{num: string, title: string, text: string}>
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
     * @param  list<array{title: string, text: string}>  $items
     */
    public static function save(SiteModule $module, array $items): void
    {
        $normalized = [];

        foreach (array_values($items) as $index => $item) {
            $normalized[] = [
                'num' => self::number($index),
                'title' => (string) ($item['title'] ?? ''),
                'text' => (string) ($item['text'] ?? ''),
            ];
        }

        $content = $module->content ?? [];
        $content['items'] = $normalized;
        $module->update(['content' => $content]);
    }

    public static function number(int $index): string
    {
        return str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
    }
}
