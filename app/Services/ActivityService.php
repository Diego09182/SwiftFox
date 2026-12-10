<?php

namespace App\Services;

use App\Models\Activity;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ActivityService extends AbstractService
{
    protected string $cacheTag = 'activities';

    protected function getModelClass(): string
    {
        return Activity::class;
    }

    public function getActivities(int $perPage = 6)
    {
        $page = request('page', 1);
        $key = $this->cacheKey("index_page_{$page}");

        return $this->rememberEmpty($key, 600, function () use ($perPage) {
            return Activity::latest()->paginate($perPage);
        });
    }

    public function createActivity(array $data, ?UploadedFile $file = null): Activity
    {
        // =========================
        // 檔案處理（統一欄位）
        // =========================
        if ($file) {
            $data['filename'] = $file->getClientOriginalName();
            $data['path'] = $file->store('activities', 'public');
        }

        // =========================
        // 建立資料
        // =========================
        $activity = Activity::create($data);

        // =========================
        // 清快取
        // =========================
        $this->clearCache();

        return $activity->fresh();
    }

    public function deleteActivity(Activity $activity): void
    {
        // =========================
        // 刪檔案
        // =========================
        if ($activity->path && Storage::disk('public')->exists($activity->path)) {
            Storage::disk('public')->delete($activity->path);
        }

        // =========================
        // 刪資料
        // =========================
        $activity->delete();

        $this->clearCache($activity->id);
    }

    public function clearCache(?int $id = null): void
    {
        if ($id) {
            $this->flushCache($this->cacheKey("show_{$id}"));
        }

        $this->flushCache();
    }
}
