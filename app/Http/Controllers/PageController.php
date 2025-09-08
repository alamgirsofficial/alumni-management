<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Event;
use App\Models\AboutUs;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {

        $events = Event::latest()->paginate(3);
        $blogs = Blog::latest()->paginate(3);
        $about = AboutUs::first();

        return view('frontend.pages.home', compact(
            'events',
            'blogs',
            'about'
        ));
    }




    public function events()

    {
        $breadcrumbs = [
            ['title' => 'হোম', 'url' => route('home')],
            ['title' => 'ইভেন্টস', 'url' => '']
        ];

        $events = Event::with(['registrations' => function ($q) {
            $q->where('user_id', auth()->id());
        }])
        ->take(3)
        ->get();

        return view('frontend.pages.event', compact(
            'breadcrumbs',
            'events'
        ));
    }

    // event view section 
    public function viewEvent($id){

        $event = Event::findOrFail($id);


        $recentEvent = Event::where('id', '!=', $id)
            ->latest()
            ->take(3)
            ->get();

        return view('frontend.events.event-details', compact(
            'event',
            'recentEvent'
        ));
    }


    public function blogs()
    {
        $breadcrumbs = [
            ['title' => 'হোম', 'url' => route('home')],
            ['title' => 'ব্লগ', 'url' => '']
        ];
        $blogs = Blog::where('status', 'publish')
            ->latest()
            ->paginate(5);
        $recentPosts = Blog::where('status', 'publish')
            ->latest()
            ->take(5)
            ->get();
        return view('frontend.pages.blog', compact(
            'breadcrumbs',
            'blogs',
            'recentPosts'
        ));
    }
    public function viewPost($id)
    {
        $breadcrumbs = [
            ['title' => 'হোম', 'url' => route('home')],
            ['title' => 'ব্লগ', 'url' => route('blog-page')],
            ['title' => 'বিস্তারিত', 'url' => '']
        ];

        // ব্লগ খুঁজে আনা
        $blog = Blog::findOrFail($id);

        // Related / Recent Posts
        $recentPosts = Blog::where('status', 'publish')
            ->where('id', '!=', $id)
            ->latest()
            ->take(5)
            ->get();

        return view('frontend.pages.blog-details', compact('breadcrumbs', 'blog', 'recentPosts'));
    }





    public function gallery()
    {
        $breadcrumbs = [
            ['title' => 'হোম', 'url' => route('home')],
            ['title' => 'গ্যালারি', 'url' => '']
        ];
        return view('frontend.pages.gallery', compact(
            'breadcrumbs'
        ));
    }
}
