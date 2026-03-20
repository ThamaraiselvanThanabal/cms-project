<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RejectPostRequest;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostCollection;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends ApiController
{
    public function __construct(
        private readonly PostService $postService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $perPage = $request->integer('per_page', 20);
        $posts = $this->postService->getPostsForUser($request->user(), $perPage);

        return $this->successResponse(new PostCollection($posts));
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        // echo "Creating post with title: " . $request->validated('title') . "\n";
        $post = $this->postService->createPost(
            $request->user(),
            $request->validated()
        );

        $post->load(['author:id,name', 'approver:id,name']);

        return $this->successResponse(new PostResource($post), 201);
    }

    public function update(UpdatePostRequest $request, Post $post): JsonResponse
    {
        $post = $this->postService->updatePost($post, $request->validated());

        $post->load(['author:id,name', 'approver:id,name']);

        return $this->successResponse(new PostResource($post));
    }

    public function approve(Request $request, Post $post): JsonResponse
    {
        $this->authorize('approve', $post);

        $post = $this->postService->approvePost($post, $request->user());

        $post->load(['author:id,name', 'approver:id,name']);

        return $this->successResponse(new PostResource($post));
    }

    public function reject(RejectPostRequest $request, Post $post): JsonResponse
    {
        $this->authorize('reject', $post);

        $post = $this->postService->rejectPost(
            $post,
            $request->user(),
            $request->validated('reason')
        );

        $post->load(['author:id,name', 'approver:id,name']);

        return $this->successResponse(new PostResource($post));
    }

    public function destroy(Request $request, Post $post): JsonResponse
    {
        $this->authorize('delete', $post);

        $this->postService->deletePost($post, $request->user());

        return $this->successResponse(['message' => 'Post deleted']);
    }
}
