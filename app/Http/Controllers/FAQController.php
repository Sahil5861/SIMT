<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\FAQ;

use App\Models\WebPages;
use Illuminate\Support\Facades\Auth;

class FAQController extends Controller
{
    
    protected $my_pages;

    public function __construct()
    {
        $this->my_pages = WebPages::where('status', 1)->get();
    }


    public function index(){

        if (Auth::user()->name != 'admin'  && Auth::user()->name != 'Admin') {
            abort(403, 'No permission to access this resource.');
        }
        $faqs = FAQ::with('page')->orderBy('created_at', 'asc')->get();    
        return view('admin.faq.index', compact('faqs'));
    }

    public function create(){
        if (Auth::user()->name != 'admin'  && Auth::user()->name != 'Admin') {
            abort(403, 'No permission to access this resource.');
        }

        $pages = WebPages::where('status', 1)->get();


        return view('admin.faq.add', compact('pages'));
    }

    public function edit($id){
        if (Auth::user()->name != 'admin'  && Auth::user()->name != 'Admin') {
            abort(403, 'No permission to access this resource.');
        }
        $faq = FAQ::find($id);

        // dd($page);exit;

        $pages = $this->my_pages;
        return view('admin.faq.add', compact('faq', 'pages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'page_name'        => 'required|string|max:255',          
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);


        // dd($request->all());exit;

        // UPDATE
        if ($request->id) {

            $seo = FAQ::findOrFail($request->id);

            $seo->update([
                'page_name'        => $request->page_name,              
                'question' => $request->question,
                'answer' => $request->answer,
            ]);

            return redirect()->route('admin.faq.index')
                ->with('message', 'FAQ updated successfully!');
        }

        // CREATE
        FAQ::create([
            'page_name'        => $request->page_name,       
            'question' => $request->question,
            'answer' => $request->answer,
            'status'           => 1
        ]);

        return redirect()->route('admin.faq.index')
            ->with('message', 'FAQ created successfully!');
    }
    
    public function destroy($id){   
       
        $page = FAQ::find($id);
       
        $page->delete();
        return redirect()->back()->with('message', 'Tags deleted successfully!');
    }
}
