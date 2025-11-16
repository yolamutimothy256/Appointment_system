<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function create()
{
    return view('create');
}
    public function store(Request $request)
    {
        $appointment = new Appointment();
        $appointment->fname = $request->input('fname');
        $appointment->date = $request->input('location');
        $appointment->location = $request->input('pnumber');
        $appointment->pnumber= $request->input('pnumber');
        $appointment->save();
        return redirect()->route('display');
    }

    
   public function show()
    {
         $appointment=Appointment::all();
         return view('index',compact('appointment'));
    }


     public function edit($id)
    {
          $appointment=Appointment::findOrFail($id); 
          return view('edit',compact('appointment'));

    }


   public function update(Request $request,$id)
    {
        
        $appointment=Appointment::findOrFail($id); 
        $appointment->fname = $request->input('fname');
        $appointment->date = $request->input('location');
        $appointment->location = $request->input('pnumber');
        $appointment->pnumber= $request->input('pnumber');
        $appointment->update();
        return redirect()->route('display');


    }


   public function destroy($id)
    {
        
       $appointment=Appointment::findOrFail($id);
       $appointment->delete();
       return redirect()->route('display');
}
}
