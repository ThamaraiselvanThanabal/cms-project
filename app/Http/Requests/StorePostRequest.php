<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAuthor();
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    $exists = Post::where('user_id', $this->user()->id)
                        ->where('title', $value)
                        ->exists();

                    if ($exists) {
                        $fail('You have already created a post with this title.');
                    }
                },
            ],
            'body' => ['required', 'string'],
        ];
    }
}
