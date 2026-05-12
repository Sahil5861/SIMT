<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SocialLinks;

use Illuminate\Support\Facades\Auth;

class SocialController extends Controller
{
       

    public function index(){

        if (Auth::user()->name != 'admin'  && Auth::user()->name != 'Admin') {
            abort(403, 'No permission to access this resource.');
        }
        $social_links = SocialLinks::first();    
        return view('admin.social_links.add', compact('social_links'));
    }


    public function store(Request $request)
    {      

        // dd($request->all());exit;

        // UPDATE
        if ($request->id) {

            $seo = SocialLinks::findOrFail($request->id);

            $seo->update([
                'facebook'        => $request->facebook,              
                'twitter'         => $request->twitter,
                'linkedin'        => $request->linkedin,
                'instagram'       => $request->instagram,
                'youtube'         => $request->youtube,
                'whatsapp'        => $request->whatsapp,
            ]);


            // dd($seo);exit;

            return redirect()->back()
                ->with('message', 'Social Links updated successfully!');
        }

        // CREATE
        SocialLinks::create([
            'facebook'        => $request->facebook,              
            'twitter'         => $request->twitter,
            'linkedin'        => $request->linkedin,
            'instagram'       => $request->instagram,
            'youtube'         => $request->youtube,
            'whatsapp'        => $request->whatsapp,
        ]);

        return redirect()->back()
            ->with('message', 'Social Links created successfully!');
    }
    
}
