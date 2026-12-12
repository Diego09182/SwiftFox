<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class PointService
{
    public function award(User $user, int $points, callable $operation)
    {
        return DB::transaction(function () use ($user, $points, $operation) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $result = $operation();
            $lockedUser->increment('points', $points);

            return $result;
        });
    }
}
