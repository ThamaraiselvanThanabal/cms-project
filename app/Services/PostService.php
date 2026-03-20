<?php

namespace App\Services;

use App\Models\Post;
use App\Models\PostLog;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PostService
{
    public function getPostsForUser(User $user, int $perPage = 20): LengthAwarePaginator
    {
        $query = Post::with(['author:id,name', 'approver:id,name']);

        if ($user->isAuthor()) {
            $query->where('user_id', $user->id);
        }

        return $query->latest()->paginate($perPage);
    }

    public function createPost(User $user, array $data): Post
    {
        return DB::transaction(function () use ($user, $data) {
            $post = Post::create(array_merge($data, [
                'user_id' => $user->id,
                'status' => 'pending',
            ]));

            $this->log($post, $user, 'created', 'Post created');

            return $post;
        });
    }

    public function updatePost(Post $post, array $data): Post
    {
        return DB::transaction(function () use ($post, $data) {
            $post->fill($data);

            if ($post->isDirty(['title', 'body'])) {
                $post->status = 'pending';
                $post->approved_by = null;
                $post->rejected_reason = null;
            }

            $post->save();

            return $post;
        });
    }

    public function approvePost(Post $post, User $user): Post
    {
        return DB::transaction(function () use ($post, $user) {
            $post->status = 'approved';
            $post->approved_by = $user->id;
            $post->rejected_reason = null;
            $post->save();

            $this->log($post, $user, 'approved', 'Post approved');

            return $post;
        });
    }

    public function rejectPost(Post $post, User $user, string $reason): Post
    {
        return DB::transaction(function () use ($post, $user, $reason) {
            $post->status = 'rejected';
            $post->approved_by = null;
            $post->rejected_reason = $reason;
            $post->save();

            $this->log($post, $user, 'rejected', $reason);

            return $post;
        });
    }

    public function deletePost(Post $post, User $user): bool
    {
        return DB::transaction(function () use ($post, $user) {
            $this->log($post, $user, 'deleted', 'Post deleted');

            return $post->delete();
        });
    }

    private function log(Post $post, User $user, string $action, ?string $detail = null): PostLog
    {
        return PostLog::create([
            'post_id' => $post->id,
            'user_id' => $user->id,
            'action' => $action,
            'detail' => $detail,
        ]);
    }
}
