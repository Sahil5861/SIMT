<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SEOPages;

use App\Models\WebPages;
use Illuminate\Support\Facades\Auth;

class SEOController extends Controller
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
        $pages = SEOPages::with('page')->orderBy('created_at', 'asc')->get();    
        return view('admin.seo.index', compact('pages'));
    }

    public function create(){
        if (Auth::user()->name != 'admin'  && Auth::user()->name != 'Admin') {
            abort(403, 'No permission to access this resource.');
        }

        $added_page = SEOPages::pluck('page_name')->toArray();

        $pages = WebPages::where('status', 1)->whereNotIn('page_key', $added_page)->get();


        return view('admin.seo.add', compact('pages'));
    }

    public function edit($id){
        if (Auth::user()->name != 'admin'  && Auth::user()->name != 'Admin') {
            abort(403, 'No permission to access this resource.');
        }
        $page = SEOPages::find($id);

        // dd($page);exit;

        $pages = $this->my_pages;
        return view('admin.seo.add', compact('page', 'pages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'page_name'        => 'required|string|max:255',          
            'page_script' => 'required|string',
        ]);


        // dd($request->all());exit;

        // UPDATE
        if ($request->id) {

            $seo = SEOPages::findOrFail($request->id);

            $seo->update([
                'page_name'        => $request->page_name,              
                'meta_desc' => $request->meta_description,
                'page_script' => $request->page_script,
                'seo_title' => $request->seo_title,
                'seo_content' => $request->seo_content,
            ]);


            // dd($seo);exit;

            return redirect()->route('admin.seo.pages.index')
                ->with('message', 'SEO Page updated successfully!');
        }

        // CREATE
        SEOPages::create([
            'page_name'        => $request->page_name,       
            'meta_desc' => $request->meta_description,
            'page_script' => $request->page_script,
            'seo_title' => $request->seo_title,
            'seo_content' => $request->seo_content,
            'status'           => 1
        ]);

        return redirect()->route('admin.seo.pages.index')
            ->with('message', 'SEO Page created successfully!');
    }
    
    public function destroy($id){   
       
        $page = SEOPages::find($id);
       
        $page->delete();
        return redirect()->back()->with('message', 'Tags deleted successfully!');
    }
}
