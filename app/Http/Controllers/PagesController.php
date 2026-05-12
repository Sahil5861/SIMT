<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function index_fee(){

        $page = Page::where('type', 'fee_structure')->first();
        return view('admin.pages.fee', compact('page'));
    }


    public function index_scholar(){

        $page = Page::where('type', 'scholar_ship')->first();
        return view('admin.pages.scholar', compact('page'));
    }

    public function index_apply(){
        $page = Page::where('type', 'apply_now')->first();
        return view('admin.pages.apply_now', compact('page'));
    }


    public function feesave(Request $request){
        $request->validate([
            'title' => 'required',
            'tag' => 'nullable',
            'content' => 'required',
        ]);


        $page = !empty($request->id) ? Page::where('id', $request->id)->first() :  new Page();

        $page->title = $request->title;
        $page->tag = $request->tag ?? null;
        $page->content = $request->content;        
        $page->type = $request->page_type;

        if ($page->save()) {
            $message = !empty($request->id) ? 'Updated successfully !' : 'Added Successfully';

            return back()->with('message', $message);
        }


    }

    public function scholarsave(Request $request){
        $request->validate([
            'title' => 'required',
            'tag' => 'nullable',
            'content' => 'required',
        ]);


        $page = !empty($request->id) ? Page::where('id', $request->id)->first() :  new Page();

        $page->title = $request->title;
        $page->tag = $request->tag ?? null;
        $page->content = $request->content;        
        $page->type = $request->page_type;

        if ($page->save()) {
            $message = !empty($request->id) ? 'Page Updated successfully !' : 'Page Added Successfully';

            return back()->with('message', $message);
        }


    }



    public function applynowsave(Request $request){
        $request->validate([
            'title' => 'required',
            'tag' => 'nullable',
        ]);

        $page = !empty($request->id) ? Page::where('id', $request->id)->first() :  new Page();
        $page->title = $request->title;
        $page->tag = $request->tag ?? null;
        $page->type = $request->page_type;

        if ($page->save()) {
            $message = !empty($request->id) ? 'Page Updated successfully !' : 'Page Added Successfully';

            return back()->with('message', $message);
        }
    }
}