<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdmissioneContact;

class AdmissionContactController extends Controller
{
    public function index(){
        $college_contacts = AdmissioneContact::orderBy('created_at', 'desc')->get(); 
        return view('admin.admission_contact.index', compact('college_contacts'));
    }

    public function create(){        
        return view('admin.admission_contact.add');
    }

    public function edit($id){  
        $id = base64_decode($id);      
        $college_contact = AdmissioneContact::where('id', $id)->first();


        // dd($college_contact);exit;
        return view('admin.admission_contact.add', compact('college_contact'));
    }


    public function store(Request $request)
    {

        

        
        $request->validate([            
            'contact_number' => 'required|max:10',            
        ]);


        if (!empty($request->id)) {

            $brochure = AdmissioneContact::findOrFail($request->id);

            $brochure->update([
                'contact_number' => $request->contact_number             
            ]);

            return redirect()->back()->with('message', 'Contact updated successfully');

        } else {

            AdmissioneContact::create([
                'contact_number' => $request->contact_number
            ]);

            

            return redirect()->back()->with('message', 'Contact Added successfully');

        }
    }

    public function destroy($id){
        $enquiry = AdmissioneContact::where('id', $id)->first();
        

        if ($enquiry) {
            $enquiry->delete();
        }
        return redirect()->back()->with('message', 'Contact deleted successfully!');
    }
}
