<?php

namespace App\Services;

use App\Models\Opinion;
use App\Models\Record;
use DomainException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class OpinionService extends AbstractService
{
    protected string $cacheTag = 'opinions';

    protected function getModelClass(): string
    {
        return Opinion::class;
    }

    public function getOpinions(int $perPage = 3)
    {
        $page = request('page', 1);
        $key = $this->cacheKey("index_page_{$page}_{$perPage}");

        return $this->rememberEmpty($key, 600, fn () => Opinion::orderByDesc('id')->paginate($perPage));
    }

    public function getOpinionById(int $id): Opinion
    {
        $key = $this->cacheKey("show_{$id}");

        return $this->rememberEmpty($key, 600, fn () => Opinion::findOrFail($id));
    }

    public function createOpinion(array $data): Opinion
    {
        $data['content'] = nl2br($data['content']);
        $data['user_id'] = Auth::id();
        $opinion = Opinion::create($data);
        $this->clearCache();

        return $opinion->fresh();
    }

    public function deleteOpinion(Opinion $opinion): void
    {
        $opinion->delete();
        $this->clearCache($opinion->id);
    }

    public function vote(Opinion $opinion, string $voteType): Opinion
    {
        if (! in_array($voteType, ['agree', 'disagree'], true)) {
            throw new InvalidArgumentException('不合法的投票類型');
        }

        $userId = Auth::id();

        if (! $userId) {
            throw new DomainException('使用者未登入');
        }

        try {
            $updatedOpinion = DB::transaction(function () use ($opinion, $userId, $voteType) {
                $lockedOpinion = Opinion::whereKey($opinion->id)->lockForUpdate()->firstOrFail();

                if ((int) $lockedOpinion->status !== 1) {
                    throw new DomainException('此議題已停止投票');
                }

                if ($lockedOpinion->finished_time && now()->greaterThanOrEqualTo($lockedOpinion->finished_time)) {
                    throw new DomainException('此議題投票已截止');
                }

                if ($this->userVoted($userId, $lockedOpinion->id)) {
                    throw new DomainException('您已經對這個議題投過票');
                }

                $lockedOpinion->increment($voteType);
                $lockedOpinion->increment('count');

                Record::create([
                    'user_id' => $userId,
                    'opinion_id' => $lockedOpinion->id,
                ]);

                return $lockedOpinion->fresh();
            });
        } catch (QueryException) {
            throw new DomainException('您已經對這個議題投過票');
        }

        $this->clearCache($opinion->id);

        return $updatedOpinion;
    }

    protected function userVoted(int $userId, int $opinionId): bool
    {
        return Record::where('user_id', $userId)
            ->where('opinion_id', $opinionId)
            ->exists();
    }

    public function clearCache(?int $id = null): void
    {
        if ($id) {
            $this->flushCache($this->cacheKey("show_{$id}"));
        }
        $this->flushCache();
    }
}
