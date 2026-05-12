<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Broucher;

class BrochureController extends Controller
{
    public function index(){
        $brochures = Broucher::orderBy('created_at', 'desc')->get(); 
        return view('admin.brochure.index', compact('brochures'));
    }

    public function create(){        
        return view('admin.brochure.add');
    }

    public function edit($id){  
        $id = base64_decode($id);
        $brochure = Broucher::where('id', $id)->first();
        return view('admin.brochure.add', compact('brochure'));
    }


    public function store(Request $request)
    {

        

        
        $request->validate([
            'name'         => 'required|string|max:255',
            'publish_date' => 'nullable|date',
            'pdf_path'     => 'nullable|mimes:pdf|'
        ]);

        // dd($request->all());exit;

        $pdfPath = null;

        if ($request->hasFile('pdf_path')) {

            // delete old brochure file if exists
            $oldBrochure = Broucher::first();

            if ($oldBrochure && !empty($oldBrochure->pdf_path) && file_exists(public_path($oldBrochure->pdf_path))) {
                unlink(public_path($oldBrochure->pdf_path));
            }

            $pdf = $request->file('pdf_path');
            $pdfName = 'simt_brochure.'. $pdf->getClientOriginalExtension();
            $pdf->move(public_path('brochure'), $pdfName);

            $pdfPath = 'brochure/' . $pdfName;
        }


        

        if (!empty($request->id)) {

            $brochure = Broucher::findOrFail($request->id);

            $brochure->update([
                'name'         => $request->name,
                'publish_date' => $request->publish_date,
                'pdf_path'     => $pdfPath ?? $brochure->pdf_path
            ]);

            return redirect()->back()->with('message', 'Brochure updated successfully');

        } else {

            Broucher::create([
                'name'         => $request->name,
                'publish_date' => $request->publish_date,
                'pdf_path'     => $pdfPath
            ]);

            

            return redirect()->back()->with('message', 'Brochure uploaded successfully');

        }
    }

    public function destroy($id){
        $enquiry = Broucher::where('id', $id)->first();
        

        if ($enquiry) {
            $enquiry->delete();
        }
        return redirect()->back()->with('message', 'Brochure deleted successfully!');
    }




}
