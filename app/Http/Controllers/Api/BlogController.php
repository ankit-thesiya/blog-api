<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Traits\ApiResponseTrait;

class BlogController extends Controller
{
    use ApiResponseTrait;

    // List blogs with search, sort, pagination
    public function index(Request $request)
    {
        try {
            $query = Blog::withCount('likes')->with('user');

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%$search%")
                      ->orWhere('description', 'like', "%$search%");
                });
            }

            if ($request->sort === 'most_liked') {
                $query->orderByDesc('likes_count');
            } else {
                $query->latest();
            }

            $blogs = $query->paginate(10);

            $blogs->getCollection()->transform(function ($blog) {
                $blog->is_liked = $blog->isLikedBy(auth()->user());
                return $blog;
            });

            return $this->successResponse('Blogs fetched successfully', $blogs);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to fetch blogs', $e->getMessage());
        }
    }

    // Create blog
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'image' => 'nullable|image|max:2048'
            ]);

            $imagePath = $request->file('image')?->store('blogs', 'public');

            $blog = Blog::create([
                'user_id' => auth()->id(),
                'title' => $validated['title'],
                'description' => $validated['description'],
                'image' => $imagePath
            ]);

            return $this->successResponse('Blog created successfully', $blog, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create blog', $e->getMessage());
        }
    }

    // Update blog
    public function update(Request $request, $blog_id)
    {
        try {
            $blog = Blog::find($blog_id);

            if (!$blog) {
                return $this->notFoundResponse('Blog not found');
            }

            if ($blog->user_id !== auth()->id()) {
                return $this->forbiddenResponse('You are not allowed to update this blog');
            }

            $validated = $request->validate([
                'title' => 'sometimes|string|max:255',
                'description' => 'sometimes|string',
                'image' => 'nullable|image|max:2048'
            ]);

            $blog->fill($validated);

            if ($request->hasFile('image')) {
                $blog->image = $request->file('image')->store('blogs', 'public');
            }

            $blog->save();

            return $this->successResponse('Blog updated successfully', $blog);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update blog', $e->getMessage());
        }
    }

    //  Delete blog
    public function destroy($blog_id)
    {
        try {
            $blog = Blog::find($blog_id);

            if (!$blog) {
                return $this->notFoundResponse('Blog not found');
            }

            if ($blog->user_id !== auth()->id()) {
                return $this->forbiddenResponse('You are not allowed to delete this blog');
            }

            $blog->delete();

            return $this->successResponse('Blog deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete blog', $e->getMessage());
        }
    }

    //  Toggle like
    public function toggleLike($blog_id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return $this->unauthorizedResponse('User not authenticated');
            }

            $blog = Blog::find($blog_id);
            if (!$blog) {
                return $this->notFoundResponse('Blog not found');
            }

            $existing = $blog->likes()->where('user_id', $user->id)->first();

            if ($existing) {
                $existing->delete();
                $message = 'Blog unliked';
            } else {
                $blog->likes()->create(['user_id' => $user->id]);
                $message = 'Blog liked';
            }

            return $this->successResponse($message, [
                'blog_id' => $blog->id,
                'liked_by_user' => !$existing,
                'likes_count' => $blog->likes()->count()
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to toggle like', $e->getMessage());
        }
    }
}