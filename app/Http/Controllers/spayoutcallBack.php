<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class spayoutcallBack extends Controller
{
    
    public function payoutCallback(Request $request)
    {
        
         $response = $request->getContent(); // or use file_get_contents('php://input') if needed

      //$decodedResponse = json_decode($response, true); // true for associative array

    // Store the raw response in the session (if needed)
   // session()->put('call', $decodedResponse);
        
       
          $insertdata = array(
                'callback' => $response,
                );
            DB::table('spayoutcallback')->insert($insertdata);
        
        dd($response);
        
        
    }
    
}
