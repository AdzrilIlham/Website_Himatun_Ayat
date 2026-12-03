<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class RealtimeVersionService
{
    public const CACHE_KEY = 'realtime:revisions';

    /**
     * @var array<int, string>
     */
    public const SCOPES = ['donasi', 'pengajuan', 'kampanye', 'berita', 'anak_asuh'];

    /**
     * Retrieve the revision counter map for all realtime scopes.
     *
     * @return array<string, int>
     */
    public function revisions(): array
    {
        $stored = Cache::get(self::CACHE_KEY);
        $revisions = is_array($stored) ? $stored : [];
        $dirty = ! is_array($stored);

        foreach (self::SCOPES as $scope) {
            if (! isset($revisions[$scope]) || ! is_numeric($revisions[$scope])) {
                $revisions[$scope] = 1;
                $dirty = true;
            } else {
                $revisions[$scope] = (int) $revisions[$scope];
            }
        }

        if ($dirty) {
            Cache::forever(self::CACHE_KEY, $revisions);
        }

        return $revisions;
    }

    /**
     * Increment revision counters for the given domain scopes.
     */
    public function bump(string ...$scopes): void
    {
        if ($scopes === []) {
            return;
        }

        $revisions = $this->revisions();
        $bumped = false;

        foreach ($scopes as $scope) {
            if (in_array($scope, self::SCOPES, true)) {
                $revisions[$scope] = ((int) ($revisions[$scope] ?? 0)) + 1;
                $bumped = true;
            }
        }

        if ($bumped) {
            Cache::forever(self::CACHE_KEY, $revisions);
        }
    }

    /**
     * Retrieve revision counters filtered to a subset of scopes.
     *
     * @param  array<int, string>  $scopes
     * @return array<string, int>
     */
    public function scopedRevisions(array $scopes): array
    {
        $all = $this->revisions();
        $subset = [];

        foreach ($scopes as $scope) {
            if (in_array($scope, self::SCOPES, true)) {
                $subset[$scope] = (int) ($all[$scope] ?? 1);
            }
        }

        return $subset;
    }

    /**
     * Generate a short deterministic version token for the given scopes and optional salt.
     *
     * @param  array<int, string>  $scopes
     */
    public function tokenFor(array $scopes, ?string $salt = null): string
    {
        $subset = $this->scopedRevisions($scopes);

        return substr(sha1((string) json_encode(['r' => $subset, 's' => $salt])), 0, 16);
    }
}
