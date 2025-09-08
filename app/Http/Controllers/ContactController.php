<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Contact;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{


    public function contact()
    {
        $breadcrumbs = [
            ['title' => 'হোম', 'url' => route('home')],
            ['title' => 'যোগাযোগ', 'url' => '']
        ];
        return view('frontend.pages.contact-page', compact(
            'breadcrumbs'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'batch'   => 'required|string',
            'message' => 'required|string|max:500',
        ]);

        try {
            Contact::create([
                'name'    => $request->name,
                'email'   => $request->email,
                'batch'   => $request->batch,
                'message' => $request->message
            ]);
            return response()->json([
                'status'  => 'success',
                'message' => 'আপনার বার্তা সফলভাবে পাঠানো হয়েছে।'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status'  => 'failed',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function index()
    {

        return view('backend.pages.messages');
    }

   public function getMessages()
{
    return Contact::latest()->get(); // সব মেসেজ নিয়ে আসবে
}
}
