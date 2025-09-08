<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class BlogController extends Controller
{
    public function index()
    {
        return view('backend.pages.blog-page');
    }

    public function blogShow()
    {
        $blogList = Blog::all();
        return response()->json($blogList);
    }

    public function create()
    {
        return view('backend.component.blogs.create-blog');
    }
    public function createPost(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            $post = new Blog();
            $post->title        = $request->title;
            $post->description  = $request->description;
            $post->user_id      = Auth::User()->id;
            $post->user_name    = Auth::User()->name;

            //Image upload handle           
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . Auth::id() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('blog', $imageName, 'public');
                $post->image = $imageName;
                log::info('Blog image upload successfully : ', ['image' => $imageName]);
            }
            $post->save();



            return redirect()->route('blogs.index')->with('successToast', 'Post Created Succesful');
        } catch (\Exception $e) {
            log::error('Blog creation failed: ', ['error' => $e->getMessage()]);
            return redirect()->back()->with('errorToast', 'fail to create blog post.');
        }
    }

    public  function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('backend.component.blogs.edit-blog', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            $post = Blog::findOrFail($id);
            $post->title        = $request->title;
            $post->description  = $request->description;
            $post->user_id      = Auth::User()->id;
            $post->user_name    = Auth::User()->name;

            //Image upload handle           
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . Auth::id() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('blog', $imageName, 'public');
                $post->image = $imageName;
                log::info('Blog image upload successfully : ', ['image' => $imageName]);
            }
            $post->save();
            return redirect()->route('blogs.index')->with('successToast', 'Blog Updated Succesful');
        } catch (\Exception $e) {
            log::error('Blog update failed: ', ['error' => $e->getMessage()]);
            return redirect()->back()->with('errorToast', 'fail to update blog post.');
        }
    }


    public function destroy($id)
    {
        try {
            $blog = Blog::findOrFail($id);

            // Optionally, delete the associated image file
            if ($blog->image) {
                $imagePath = public_path('storage/blog/' . $blog->image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                    Log::info('Blog image deleted successfully: ', ['image' => $blog->image]);
                }
            }
            $blog->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Blog deleted successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error('Blog deletion failed: ', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete blog.'
            ], 500);
        }
    }
}
