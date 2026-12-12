<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Post;
use App\Notifications\ResourceNotification;
use App\Services\CommentService;
use App\Services\PointService;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function __construct(
        protected CommentService $commentService
    ) {}

    public function store(StoreCommentRequest $request, Post $post)
    {
        $comment = app(PointService::class)->award(Auth::user(), 3, fn () => $this->commentService->storeComment($post, $request->validated()));

        if ($post->user_id !== Auth::id()) {
            $post->user->notify(new ResourceNotification(
                resourceType: 'comment',
                resourceId: $comment->id,
                title: '您的貼文收到新留言',
                reason: mb_substr(strip_tags($comment->content), 0, 80),
                category: $post->tag,
                url: route('forum.show', ['post' => $post->id])
            ));
        }

        return redirect()
            ->route('forum.show', ['post' => $post->id])
            ->with('success', '評論成功');
    }

    public function destroy(Post $post, Comment $comment)
    {
        $this->authorize('delete', $comment);

        $result = $this->commentService->deleteComment($comment);

        if (! $result['success']) {
            return redirect()
                ->route('forum.show', ['post' => $post->id])
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('forum.show', ['post' => $post->id])
            ->with('success', '評論已刪除');
    }
}
