<?php

if (!function_exists('generateBreadcrumbs')) {
    function generateBreadcrumbs(array $segments = []): array
    {
        if (empty($segments)) {
            return [
                ['name' => 'Home']
            ];
        }

        $breadcrumbs = [
            ['name' => 'Home', 'link' => url('/')]
        ];

        foreach ($segments as $index => $segment) {
            $isLast = $index === count($segments) - 1;

            $item = [];
            $item['name'] = $segment['name'];

            if (!$isLast && isset($segment['link'])) {
                $item['link'] = $segment['link'];
            }

            $breadcrumbs[] = $item;
        }

        return $breadcrumbs;
    }
}
