<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Http\Controllers\Public\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('Admin.Blog.IndexBlog', compact('posts'));
    }
    public function create()
    {
        return view('Admin.Blog.CreateBlog');
    }
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('Admin.Blog.EditeBlog', compact('post'));
    }

    public function store(Request $request)
    {
        $imagePath = null;
        $blog = $request->validate([
            'title'   => 'required|string|max:255',

            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
        ]);



        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('blog/'), $imageName);
            $imagePath = 'blog/' . $imageName;
        }

        Post::create([
            'title'   => $blog['title'],

            'excerpt' => $blog['excerpt'],
            'content' => $blog['content'],
            'image'   => $imagePath,
        ]);

        Alert::toast('✅ مقاله با موفقیت ایجاد شد.', 'success')->position('top-end');
        return redirect()->route('admin.blog.index');
    }


    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $blog = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);


        $imgUrl = $post->image; // مسیر قبلی در دیتابیس

        if ($request->hasFile('image')) {

            // حذف تصویر قبلی اگر وجود دارد
            if ($post->image && file_exists(public_path($post->image))) {
                unlink(public_path($post->image));
            }

            // ذخیره تصویر جدید
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $newFilename = time() . '.' . $extension;
            $file->move(public_path('blog/'), $newFilename);

            $imgUrl = 'blog/' . $newFilename; // مسیر جدید
        }

        $post->update([
            'title'   => $blog['title'],
            'excerpt' => $blog['excerpt'],
            'content' => $blog['content'],
            'image'   => $imgUrl, // بدون url()
        ]);



        Alert::toast('✅ مقاله با موفقیت ویرایش شد.', 'success')->position('top-end');
        return redirect()->route('admin.blog.index');

    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        // حذف تصویر اگر وجود دارد
        if ($post->image && file_exists(public_path($post->image))) {
            unlink(public_path($post->image));
        }

        // حذف پست از دیتابیس
        $post->delete();

        Alert::toast('🗑️ مقاله حذف شد.', 'success')->position('top-end');
        return redirect()->route('admin.blog.index');
    }
}
