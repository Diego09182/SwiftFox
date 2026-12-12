<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActivityRequest;
use App\Models\Activity;
use App\Models\User;
use App\Notifications\ResourceNotification;
use App\Services\ActivityService;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    protected ActivityService $activityService;

    public function __construct(ActivityService $activityService)
    {
        $this->activityService = $activityService;
    }

    public function index()
    {
        $activities = $this->activityService->getActivities();

        return view('swiftfox.activity.index', compact('activities'));
    }

    public function store(StoreActivityRequest $request)
    {
        $activity = $this->activityService->createActivity(
            $request->validated(),
            $request->file('file')
        );

        $activityTitle = $request->validated()['title'] ?? '新活動';
        User::query()->where('status', 1)->whereKeyNot(Auth::id())->each(
            fn (User $user) => $user->notify(new ResourceNotification(
                resourceType: 'activity',
                resourceId: $activity->id,
                title: '新活動：'.$activityTitle,
                reason: '活動資訊已更新',
                category: '活動',
                url: route('activity.index')
            ))
        );

        return response()->json([
            'success' => true,
            'message' => '活動創建成功',
        ]);
    }

    public function destroy(Activity $activity)
    {
        $this->authorize('delete', $activity);

        $this->activityService->deleteActivity($activity);

        return redirect()->route('activity.index')
            ->with('success', '活動已成功刪除！');
    }
}
