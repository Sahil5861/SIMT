<?php

namespace App\Http\Controllers;

use App\Models\HomeBannerSlide;
use App\Models\CheckboxContent;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class PagesController extends Controller
{

    public function index_home(){
        $page = Page::where('type', 'home')->first();
        $homeBannerSlides = Schema::hasTable('home_banner_slides')
            ? HomeBannerSlide::orderBy('order_number')->orderBy('id')->get()
            : collect();

        return view('admin.pages.home', compact('page', 'homeBannerSlides'));
    }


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

    
    public function index_terms(){
        $page = Page::where('type', 'terms')->first();
        return view('admin.pages.terms', compact('page'));
    }

    public function index_privacy(){
        $page = Page::where('type', 'privacy_policy')->first();
        return view('admin.pages.privacy_policy', compact('page'));
    }

    public function index_refund(){
        $page = Page::where('type', 'refund_policy')->first();
        return view('admin.pages.refund', compact('page'));
    }

    public function index_checkbox(){
        $checkboxContents = Schema::hasTable('checkbox_contents')
            ? CheckboxContent::whereIn('key', ['apply_page', 'enquiry', 'landing_page'])->get()->keyBy('key')
            : collect();

        $checkboxDefaults = $this->defaultCheckboxContents();

        return view('admin.pages.checkboxes', compact('checkboxContents', 'checkboxDefaults'));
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

    public function homesave(Request $request)
    {
        if (!Schema::hasTable('home_banner_slides')) {
            return back()->with('error', 'Please create the home_banner_slides table first using the SQL provided.');
        }

        $validator = Validator::make($request->all(), [
            'slides' => 'nullable|array',
            'slides.*.id' => 'nullable|integer',
            'slides.*.media_type' => 'required_with:slides|string|in:image,video',
            'slides.*.media' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,mp4,webm,ogg|max:51200',
            'slides.*.title' => 'nullable|string|max:255',
            'slides.*.subtitle' => 'nullable|string|max:255',
            'slides.*.description' => 'nullable|string',
            'slides.*.button_text' => 'nullable|string|max:100',
            'slides.*.button_url' => 'nullable|string|max:500',
            'slides.*.order_number' => 'nullable|integer|min:0',
            'slides.*.is_active' => 'nullable|boolean',
            'slides.*.delete' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $uploadPath = public_path('home_banners');
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        foreach ($request->input('slides', []) as $index => $slideData) {
            $slide = !empty($slideData['id']) ? HomeBannerSlide::find($slideData['id']) : new HomeBannerSlide();

            if (!$slide) {
                continue;
            }

            if (!empty($slideData['delete'])) {
                $this->deleteHomeBannerMedia($slide->media_path);
                $slide->delete();
                continue;
            }

            $mediaPath = $slide->media_path;
            if ($request->hasFile("slides.$index.media")) {
                $file = $request->file("slides.$index.media");
                $mimeType = $file->getMimeType();
                $selectedType = $slideData['media_type'] ?? 'image';

                if ($selectedType === 'image' && !str_starts_with($mimeType, 'image/')) {
                    return back()->withInput()->with('error', 'Please upload an image file for image slides.');
                }

                if ($selectedType === 'video' && !str_starts_with($mimeType, 'video/')) {
                    return back()->withInput()->with('error', 'Please upload a video file for video slides.');
                }

                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move($uploadPath, $fileName);

                $this->deleteHomeBannerMedia($slide->media_path);
                $mediaPath = 'home_banners/' . $fileName;
            }

            if (empty($mediaPath)) {
                continue;
            }

            $slide->fill([
                'media_type' => $slideData['media_type'] ?? 'image',
                'media_path' => $mediaPath,
                'title' => $slideData['title'] ?? null,
                'subtitle' => $slideData['subtitle'] ?? null,
                'description' => $slideData['description'] ?? null,
                'button_text' => $slideData['button_text'] ?? null,
                'button_url' => $slideData['button_url'] ?? null,
                'order_number' => $slideData['order_number'] ?? 0,
                'is_active' => !empty($slideData['is_active']) ? 1 : 0,
            ]);

            $slide->save();
        }

        return back()->with('message', 'Home banner slides updated successfully!');
    }

    public function checkboxsave(Request $request)
    {
        if (!Schema::hasTable('checkbox_contents')) {
            return back()->with('error', 'Please create the checkbox_contents table first using the SQL provided.');
        }

        $request->validate([
            'checkboxes' => 'required|array',
            'checkboxes.*.title' => 'required|string|max:255',
            'checkboxes.*.content' => 'required|string',
            'checkboxes.*.is_active' => 'nullable|boolean',
        ]);

        foreach ($this->defaultCheckboxContents() as $key => $default) {
            $input = $request->input("checkboxes.$key", []);

            CheckboxContent::updateOrCreate(
                ['key' => $key],
                [
                    'title' => $input['title'] ?? $default['title'],
                    'content' => $input['content'] ?? $default['content'],
                    'is_active' => !empty($input['is_active']) ? 1 : 0,
                ]
            );
        }

        return back()->with('message', 'Checkbox content updated successfully!');
    }

    private function defaultCheckboxContents(): array
    {
        $defaultText = 'I hereby authorize {{CHECKBOX_NAME}} to contact me via email, sms and WhatsApp and I confirm that I have read and understood the <a class="fw-bold" href="{{PRIVACY_POLICY_URL}}">privacy policy</a> and agree that this consent overrides my NDNC registration. I know that registration cum processing charges are ₹1000.';

        return [
            'apply_page' => [
                'title' => 'Apply Page',
                'content' => $defaultText,
            ],
            'enquiry' => [
                'title' => 'Enquiry',
                'content' => $defaultText,
            ],
            'landing_page' => [
                'title' => 'Landing Page',
                'content' => $defaultText,
            ],
        ];
    }

    private function deleteHomeBannerMedia(?string $mediaPath): void
    {
        if (!empty($mediaPath) && file_exists(public_path($mediaPath))) {
            unlink(public_path($mediaPath));
        }
    }
    
    public function termssave(Request $request){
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

    public function privacysave(Request $request){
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

    public function refundsave(Request $request){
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
}