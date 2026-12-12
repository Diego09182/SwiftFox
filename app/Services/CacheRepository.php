<?php

namespace App\Services;

use Illuminate\Cache\Repository;
use Illuminate\Support\Facades\Cache;

class CacheRepository
{
    public function store(string $tag = ''): Repository
    {
        if ($tag !== '') {
            try {
                return Cache::tags([$tag]);
            } catch (\BadMethodCallException) {
            }
        }

        return Cache::store();
    }

    public function remember(string $tag, string $key, int $ttl, callable $callback)
    {
        return $this->store($tag)->remember($key, $ttl, $callback);
    }

    public function get(string $tag, string $key)
    {
        return $this->store($tag)->get($key);
    }

    public function put(string $tag, string $key, $value, int $ttl): void
    {
        $this->store($tag)->put($key, $value, $ttl);
    }

    public function forget(string $tag, string $key): void
    {
        $this->store($tag)->forget($key);
    }

    public function flush(string $tag): void
    {
        $store = $this->store($tag);

        if ($tag !== '' && method_exists($store, 'flush')) {
            $store->flush();

            return;
        }

        $store->clear();
    }
}
