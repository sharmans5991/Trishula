<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //

     public function index()
    {

    return view('admin.panel.dash_page');
    }


//     public function appointmentShow(){
//             $appointments = Appointment::all();

//     return view('admin.panel.appointment_page', compact('appointments'));

//     }

//     public function contactShow(){

//                 $contacts = Contact::all();
//                     return view('admin.panel.contact_page', compact('contacts'));


//     }

//     public function destroyContact($id)
// {
//     try {
//         $contact = Contact::where('id', $id)->first();
        
//         $contact->delete();

//         return response()->json([
//             'success' => true,
//             'message' => 'Contact deleted successfully!'
//         ]);
//     } catch (\Exception $e) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Failed to delete contact.'
//         ]);
//     }
// }



//     public function destroyAppointment($id)
// {
//     try {
//         $appointment = Appointment::where('id', $id)->first();
        
//         $appointment->delete();

//         return response()->json([
//             'success' => true,
//             'message' => 'Appointment deleted successfully!'
//         ]);
//     } catch (\Exception $e) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Failed to appointment contact.'
//         ]);
//     }
// }



    
}
