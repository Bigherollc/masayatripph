<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function emailGuest(Request $request)
    {
        // try {
            $validator = Validator::make($request->all(), [
               'guestId'  => 'required',
               'eventId'  => 'required',
           ]);

           if($validator->fails()) {
               return response()->json(['error' => $validator->messages()], 500);
           }
            $guestId = $request->input('guestId');
            $eventId = $request->input('eventId');
            
            $failedEmails = "";

            $event = Event::where('id',$eventId)->get();
            $eventTable = Field::select('eventTable')->where('eventId',$eventId)->value('eventTable');
            $guest = DB::table($eventTable)->where('id',$guestId)->get();

            $emailField = $request->input('field');

            $email = DB::table($eventTable)->select($emailField)->where('id',$guestId)->value($emailField);

            $details = [
                'eventName' => $event[0]->eventName,
                'eventLocation' => $event[0]->eventLocation,
                'eventDate' => $event[0]->eventDate,
                'eventDateEnd' => $event[0]->eventDateEnd,
                'subject' => $event[0]->subject,
                'message' => $event[0]->message,
                'logo' => $event[0]->bmp,
                'qr' => $guest[0]->qrCodeString,
                'email' => $email,
            ];

             if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $failedEmails .= $email;
                $failedEmails .= "\n";
                //return response()->json(['message' => 'error'],200);
            }
            else {
                \Mail::to($email)->send(new \App\Mail\RegistrationEmail($details));
                DB::table($eventTable)->where('id', $guestId)->update(array('emailStatus' => 1));
            }

            return response()->json(['message' => 'success','failedEmails' => $failedEmails],200);
        
        // }
        // catch (\Exception $e) {
        //     return response()->json(['message' => 'error', 'error' => $e->getMessage()], 500);
        // }
        
	 }

    public function sendManyEmail(Request $request)
    {
        try {
            $eventId = $request->input('eventId');
            $guestlist = explode(",", $request->input('guestlist'));
            
            $event = Event::where('id',$eventId)->get();
            $eventTable = Field::select('eventTable')->where('eventId',$eventId)->value('eventTable');

            $emailField = $request->input('field');

            for($i=0;$i<count($guestlist);$i++)
            {   
                $guest = DB::table($eventTable)->where('id',$guestlist[$i])->get();
                $email = DB::table($eventTable)->select($emailField)->where('id',$guestlist[$i])->value($emailField);

                $details = [
                    'eventName' => $event[0]->eventName,
                    'eventLocation' => $event[0]->eventLocation,
                    'eventDate' => $event[0]->eventDate,
                    'eventDateEnd' => $event[0]->eventDateEnd,
                    'subject' => $event[0]->subject,
                    'message' => $event[0]->message,
                    'logo' => $event[0]->bmp,
                    'qr' => $guest[0]->qrCodeString,
                    'email' => $email,
                ];

                \Mail::to($email)->send(new \App\Mail\RegistrationEmail($details));
                DB::table($eventTable)->where('id', $guestlist[$i])->update(array('emailStatus' => 1));
            }   
        
            return response()->json(['message' => 'Email Sent!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['message' => 'error', 'error' => $e->getMessage()], 500);
        }
    
     }

    public function emailMultipleGuest(Request $request)
    {
        // try {

            $eventId = $request->input('eventId');
            $guestlist = $request->input('guestlist');
            
            $failedEmails = "";

            $event = Event::where('id',$eventId)->get();
            $eventTable = Field::select('eventTable')->where('eventId',$eventId)->value('eventTable');

            $emailField = $request->input('field');

            for($i=0;$i<count($guestlist);$i++)
            {   
                $guest = DB::table($eventTable)->where('id',$guestlist[$i])->get();
                $email = DB::table($eventTable)->select($emailField)->where('id',$guestlist[$i])->value($emailField);

                $details = [
                    'eventName' => $event[0]->eventName,
                    'eventLocation' => $event[0]->eventLocation,
                    'eventDate' => $event[0]->eventDate,
                    'eventDateEnd' => $event[0]->eventDateEnd,
                    'subject' => $event[0]->subject,
                    'message' => $event[0]->message,
                    'logo' => $event[0]->bmp,
                    'qr' => $guest[0]->qrCodeString,
                    'email' => $email,
                ];

                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $failedEmails .= $email;
                    $failedEmails .= "\n";
                    //return response()->json(['message' => 'error'],200);
                }
                else {
                    \Mail::to($email)->send(new \App\Mail\RegistrationEmail($details));
                    DB::table($eventTable)->where('id', $guestlist[$i])->update(array('emailStatus' => 1));
                }
                
            }   
        
            return response()->json(['message' => 'success', 'failedEmails' => $failedEmails],200);
        // }
        // catch (\Exception $e) {
        //     return response()->json(['message' => 'error', 'error' => $e->getMessage()], 200);
        // }
     }
}