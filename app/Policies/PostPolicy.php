<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Post $post): bool
    {
        if ($user->isAdmin() || $user->isManager()) {
            return true;
        }

        return $post->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAuthor();
    }

    public function update(User $user, Post $post): bool
    {
        if ($user->isAdmin() || $user->isManager()) {
            return true;
        }

        return $post->user_id === $user->id;
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->isAdmin();
    }

    public function approve(User $user, Post $post): bool
    {
        return $user->isManager() || $user->isAdmin();
    }

    public function reject(User $user, Post $post): bool
    {
        return $user->isManager() || $user->isAdmin();
    }
}
