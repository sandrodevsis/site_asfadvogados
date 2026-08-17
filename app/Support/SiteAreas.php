<?php

namespace App\Support;

use App\Models\SiteModule;

final class SiteAreas
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function tabs(SiteModule $module): array
    {
        $tabs = ($module->content ?? [])['tabs'] ?? [];

        if (! is_array($tabs)) {
            return [];
        }

        $normalized = [];

        foreach ($tabs as $key => $tab) {
            if (! is_string($key) || $key === '' || ! is_array($tab)) {
                continue;
            }

            $normalized[$key] = $tab;
        }

        return $normalized;
    }

    public static function tabExists(SiteModule $module, string $tab): bool
    {
        return array_key_exists($tab, self::tabs($module));
    }

    /**
     * @return list<array{num: string, title: string, desc: string, is_enabled: bool}>
     */
    public static function items(SiteModule $module, string $tab): array
    {
        $items = self::tabs($module)[$tab]['items'] ?? [];

        if (! is_array($items)) {
            return [];
        }

        return collect($items)
            ->filter(fn (mixed $item): bool => is_array($item))
            ->map(fn (array $item): array => [
                'num' => (string) ($item['num'] ?? ''),
                'title' => (string) ($item['title'] ?? ''),
                'desc' => (string) ($item['desc'] ?? ''),
                'is_enabled' => self::isEnabled($item),
            ])
            ->values()
            ->all();
    }

    /**
     * @return list<array{id: int, order: int, num: string, title: string, desc: string, is_enabled: bool}>
     */
    public static function itemsForForm(SiteModule $module, string $tab): array
    {
        return collect(self::items($module, $tab))
            ->values()
            ->map(fn (array $item, int $index): array => [
                'id' => $index + 1,
                'order' => $index + 1,
                'num' => self::number($index),
                'title' => $item['title'],
                'desc' => $item['desc'],
                'is_enabled' => $item['is_enabled'],
            ])
            ->all();
    }

    /**
     * @return array<string, array{key: string, label: string, tagline: string, cta: string, area_label: string, items: list<array{id: int, order: int, num: string, title: string, desc: string, is_enabled: bool}>}>
     */
    public static function forForm(SiteModule $module): array
    {
        $result = [];

        foreach (self::tabs($module) as $key => $tab) {
            $result[$key] = [
                'key' => $key,
                'label' => (string) ($tab['label'] ?? $key),
                'tagline' => (string) ($tab['tagline'] ?? ''),
                'cta' => (string) ($tab['cta'] ?? ''),
                'area_label' => (string) ($tab['area_label'] ?? ''),
                'items' => self::itemsForForm($module, $key),
            ];
        }

        return $result;
    }

    /**
     * @param  array<string, mixed>  $content
     * @return array<string, mixed>
     */
    public static function forHome(array $content): array
    {
        $tabs = is_array($content['tabs'] ?? null) ? $content['tabs'] : [];
        $normalized = [];

        foreach ($tabs as $key => $tab) {
            if (! is_string($key) || $key === '' || ! is_array($tab)) {
                continue;
            }

            $items = is_array($tab['items'] ?? null) ? $tab['items'] : [];
            $enabled = [];

            foreach ($items as $item) {
                if (! is_array($item) || ! self::isEnabled($item)) {
                    continue;
                }

                $enabled[] = [
                    'num' => self::number(count($enabled)),
                    'title' => (string) ($item['title'] ?? ''),
                    'desc' => (string) ($item['desc'] ?? ''),
                ];
            }

            $normalized[$key] = [
                ...$tab,
                'items' => $enabled,
            ];
        }

        return [
            ...$content,
            'tabs' => $normalized,
        ];
    }

    /**
     * @return array{id: int, order: int, num: string, title: string, desc: string, is_enabled: bool}|null
     */
    public static function itemForForm(SiteModule $module, string $tab, int $id): ?array
    {
        return collect(self::itemsForForm($module, $tab))->firstWhere('id', $id);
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

    public static function maxOrder(SiteModule $module, string $tab, bool $creating): int
    {
        $count = count(self::items($module, $tab));

        return $creating ? $count + 1 : max(1, $count);
    }

    /**
     * @param  list<array{num?: string, title: string, desc: string, is_enabled?: bool}>  $items
     * @param  array{title: string, desc: string, is_enabled?: bool}  $item
     * @return list<array{num?: string, title: string, desc: string, is_enabled?: bool}>
     */
    public static function insertAt(array $items, array $item, int $order): array
    {
        $order = max(1, min($order, count($items) + 1));
        array_splice($items, $order - 1, 0, [$item]);

        return array_values($items);
    }

    /**
     * @param  list<array{num: string, title: string, desc: string, is_enabled: bool}>  $items
     * @return list<array{num: string, title: string, desc: string, is_enabled: bool}>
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
     * @param  list<array{title: string, desc: string, is_enabled?: bool}>  $items
     */
    public static function saveItems(SiteModule $module, string $tab, array $items): void
    {
        $content = $module->content ?? [];
        $tabs = is_array($content['tabs'] ?? null) ? $content['tabs'] : [];

        if (! isset($tabs[$tab]) || ! is_array($tabs[$tab])) {
            return;
        }

        $normalized = [];

        foreach (array_values($items) as $index => $item) {
            $normalized[] = [
                'num' => self::number($index),
                'title' => (string) ($item['title'] ?? ''),
                'desc' => (string) ($item['desc'] ?? ''),
                'is_enabled' => self::isEnabled($item),
            ];
        }

        $tabs[$tab]['items'] = $normalized;
        $content['tabs'] = $tabs;
        $module->update(['content' => $content]);
    }

    public static function number(int $index): string
    {
        return str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
    }
}
