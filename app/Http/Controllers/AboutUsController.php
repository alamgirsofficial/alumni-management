<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AboutUs;

class AboutUsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
      public function index()
    {

        $breadcrumbs = [
            ['title' => 'হোম', 'url' => route('home')],
            ['title' => 'আমাদের সম্পর্কে', 'url' => '']
        ];
        $about = AboutUs::first();

        return view('frontend.pages.about', compact(
            'breadcrumbs',
            'about'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(AboutUs $aboutUs)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AboutUs $aboutUs)
    {
        $about = AboutUs::first();
        return view('backend.pages.about-edit', compact('about'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AboutUs $aboutUs)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'mission' => 'required|string',
            'vision' => 'required|string',
        ]);

        $about = AboutUs::first();
        if (!$about) {
            $about = new AboutUs();
        }

        $about->title = $request->input('title');
        $about->description = $request->input('description');
        $about->mission = $request->input('mission');
        $about->vision = $request->input('vision');
        $about->save();

        return redirect()->route('about.edit')->with('successToast', 'About Us page updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AboutUs $aboutUs)
    {
        //
    }
}
