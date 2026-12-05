<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Mail\SendEmail;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use App\Models\AdminModel;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use App\Models\EmployeeValidation;
use Illuminate\Support\Facades\Cache;
use App\Models\PgChargesUser;

use Illuminate\Support\Facades\Schema;


class adminppiwallet extends Controller
{
    
        protected function common()
    {
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
         $fav = DB::table('settings')->where('name', 'favicon')->first()->value;
        $dName = $wordsArray = explode(' ', $title);
        $dName = $wordsArray[0];
        return array('logo' => $logo,'title' => $title,'dName' => $dName,'fav' => $fav);
    }
public function kycCharges(Request $request)
{
    $charge = DB::table('ppikychargs')->first();  
    $data = $this->common();
    $data['tname'] = 'PPi Wallet';
    $data['charge'] = $charge;  

    return view('admin.ppi.charges', $data);
}


public function chargesAdd(Request $request)
{
    $validator = Validator::make($request->all(), [
        'charge' => 'required|numeric|min:1', 
        'type' =>'required',
        'status' =>'required',
        'user_id' => 'required|exists:ppikychargs,id', 
    ]);

    if ($validator->fails()) {
        $errors = $validator->errors()->first();
        return response()->json(['status' => 'ERROR', 'message' => $errors], 400);
    }

    $result = DB::table('ppikychargs')
                ->where('id', $request->user_id)  
                ->update(['charge' => $request->charge,
                'type' => $request->type, 
                'status' => $request->status, 
                'updated_at' => now()]);

    if ($result) {
        return response()->json(['status' => 'SUCCESS', 'message' => 'KYC charge updated successfully']);
    } else {
        return response()->json(['status' => 'ERROR', 'message' => 'Something went wrong']);
    }
}





    
    
}