<?php

namespace App\Services;

class AppNameMapper
{
    /**
     * @var array<string, string>
     */
    private array $packageMap;

    /**
     * @var array<string, bool>
     */
    private array $ignoredLookup;

    public function __construct()
    {
        $this->packageMap = config('monitor.package_map', []);
        $ignored = config('monitor.ignored_packages', []);
        $this->ignoredLookup = array_fill_keys(array_map('strtolower', $ignored), true);
    }

    public function isIgnored(string $packageName): bool
    {
        return isset($this->ignoredLookup[strtolower(trim($packageName))]);
    }

    public function map(string $packageName): string
    {
        $normalized = trim($packageName);
        if (isset($this->packageMap[$normalized])) {
            return $this->packageMap[$normalized];
        }

        return $normalized;
    }

    /**
     * Filter out ignored launcher/system packages and map remaining packages
     * to unique, sorted display names.
     *
     * @param  iterable<int, string>  $packageNames
     * @return array<int, string>
     */
    public function mapAndFilter(iterable $packageNames): array
    {
        $mapped = [];
        foreach ($packageNames as $packageName) {
            $pkg = trim((string) $packageName);
            if ($pkg === '' || $this->isIgnored($pkg)) {
                continue;
            }
            $mapped[$this->map($pkg)] = true;
        }

        $names = array_keys($mapped);
        sort($names, SORT_NATURAL | SORT_FLAG_CASE);

        return $names;
    }
}
