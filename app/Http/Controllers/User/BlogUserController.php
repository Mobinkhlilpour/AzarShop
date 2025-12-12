<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Public\Controller;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Http\Request;

class BlogUserController extends Controller
{
    public function index()
    {

        $setting = Setting::first();
        $this->seo()
            ->setTitle('وبلاگ | ' . $setting->site_name)
            ->setDescription('مطالب و مقالات جدید در زمینه مد، استایل و پوشاک در وبلاگ ' . $setting->site_name)
            ->setCanonical(url()->current())
            ->addImages(url('images/AA.png'));

        $this->seo()->metatags()->setKeywords('وبلاگ, مقالات مد, استایل, پوشاک, خرید آنلاین, ' . $setting->site_name);

        $this->seo()->opengraph()
            ->setTitle('وبلاگ | ' . $setting->site_name)
            ->setDescription('مطالب و مقالات جدید در زمینه مد، استایل و پوشاک')
            ->setUrl(url()->current())
            ->addImage(url('images/AA.png'))
            ->setType('website');


        $posts = Post::latest()->paginate(9);
        return view('front-shop.Blog', compact('posts'));
    }

    public function show($title)
    {

        $post = Post::where('title', $title)->firstOrFail();
        $relatedPosts = Post::where('id', '!=', $post->id)->latest()->take(3)->get();
        $setting = Setting::first();



        $this->seo()
            ->setTitle($post->title . ' | ' . $setting->site_name)
            ->setDescription(substr(strip_tags($post->content), 0, 160))
            ->setCanonical(url()->current())
            ->addImages(url($post->image ?? 'images/AA.png'));

        $this->seo()->metatags()->setKeywords($post->tags ?? 'وبلاگ, مقالات, مد, پوشاک');

        $this->seo()->opengraph()
            ->setTitle($post->title . ' | ' . $setting->site_name)
            ->setDescription(substr(strip_tags($post->content), 0, 160))
            ->setUrl(url()->current())
            ->addImage(url($post->image ?? 'images/AA.png'))
            ->setType('article');


        return view('front-shop.Blog-Info', compact('post', 'relatedPosts'));
    }

    public function search(Request $request)
    {
        $q = $request->input('q');
        $posts = Post::where('title', 'like', "%$q%")
            ->orWhere('excerpt', 'like', "%$q%")
            ->orWhere('content', 'like', "%$q%")
            ->paginate(9);
        return view('front-shop.blog', compact('posts'));
    }
}
