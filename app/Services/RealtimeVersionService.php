<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class RealtimeVersionService
{
    public const CACHE_KEY = 'realtime:revisions';

    public const EVENT_FEED_CACHE_KEY = 'realtime:event_feed';

    public const MAX_EVENT_FEED_ITEMS = 25;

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

    /**
     * Read the rolling event feed structure from cache.
     *
     * @return array{seq: int, events: array<int, array<string, mixed>>}
     */
    protected function readEventFeed(): array
    {
        $feed = Cache::get(self::EVENT_FEED_CACHE_KEY);
        if (! is_array($feed)) {
            return ['seq' => 0, 'events' => []];
        }

        return [
            'seq' => isset($feed['seq']) && is_numeric($feed['seq']) ? (int) $feed['seq'] : 0,
            'events' => isset($feed['events']) && is_array($feed['events']) ? array_values($feed['events']) : [],
        ];
    }

    /**
     * Get the latest sequence number in the rolling notification event feed.
     */
    public function latestEventSeq(): int
    {
        return (int) $this->readEventFeed()['seq'];
    }

    /**
     * Append a rich notification event to the rolling event feed and return its sequence number.
     *
     * @param  array<string, mixed>  $event
     */
    public function pushEvent(array $event): int
    {
        $feed = $this->readEventFeed();
        $seq = $feed['seq'] + 1;

        $events = $feed['events'];
        $events[] = [
            ...$event,
            'seq' => $seq,
            'created_at' => now()->timestamp,
        ];

        if (count($events) > self::MAX_EVENT_FEED_ITEMS) {
            $events = array_slice($events, -self::MAX_EVENT_FEED_ITEMS);
        }

        Cache::forever(self::EVENT_FEED_CACHE_KEY, [
            'seq' => $seq,
            'events' => $events,
        ]);

        return $seq;
    }

    /**
     * Return events newer than the given sequence number, optionally excluding events triggered by an actor.
     *
     * @return array<int, array<string, mixed>>
     */
    public function eventsSince(int $sinceSeq, ?int $excludeActorId = null, int $limit = 5): array
    {
        $feed = $this->readEventFeed();
        $matched = [];

        foreach ($feed['events'] as $event) {
            if ((int) ($event['seq'] ?? 0) <= $sinceSeq) {
                continue;
            }

            if ($excludeActorId !== null && isset($event['actor_id']) && (int) $event['actor_id'] === $excludeActorId) {
                continue;
            }

            $matched[] = $event;
        }

        return array_slice($matched, 0, $limit);
    }

    /**
     * Determine whether an event with the given key was recently pushed by the specified actor.
     */
    public function hasActorEvent(string $key, int $actorId): bool
    {
        $feed = $this->readEventFeed();

        foreach ($feed['events'] as $event) {
            if (($event['key'] ?? null) === $key && isset($event['actor_id']) && (int) $event['actor_id'] === $actorId) {
                return true;
            }
        }

        return false;
    }
}
