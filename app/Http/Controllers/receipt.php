<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use App\Models\User;
use PDF;


class receipt extends Controller
{
    public function __construct()
    {
        if(session('uid') == null)
        {
            return redirect()->to('/');
        }
    }
  public function downloadPdf(Request $res)
{
     ini_set('memory_limit', '512M');

    if (empty($res->id)) {
        return response()->json(['status' => 'ERROR', 'message' => 'Receipt Not found!'], 404); 
    }

    $receiptData = DB::table('payout_txn_report')->where('orderRefNo', $res->id)->first();
    
    if (!$receiptData) {
        return response()->json(['status' => 'ERROR', 'message' => 'No receipt data found for this ID!'], 404); 
    }

    $logoSetting = DB::table('settings')->where('name', 'logo')->first();
    $logo = $logoSetting ? $logoSetting->value : null;

    if ($logo && filter_var($logo, FILTER_VALIDATE_URL)) {
        if (strpos($logo, 'http') === 0) {
            $logoData = base64_encode(file_get_contents($logo));
            $logo = 'data:image/png;base64,' . $logoData; 
        }
    } else {
        $logo = null; 
    }

    $data = [
        'mobile'  => $receiptData->mobileNo,
        'amount'  => $receiptData->txnAmount,
        'account' => $receiptData->accountNo,
        'type'    => $receiptData->txnType,
        'bank'    => $receiptData->bankRefNo,
        'user'    => $receiptData->user_id,
        'accName' => $receiptData->accountHolderName,
        'txndate' => $receiptData->txn_date,
        'orderid' => $receiptData->orderRefNo,
        'bankname'=> $receiptData->bankname,
        'status'  => $receiptData->txnStatus,
        'logo'    => $logo 
    ];

    // Load PDF view
    $pdf = PDF::loadView('users/receipt', $data);
    
    return $pdf->download('receipt.pdf');
}

            
           
		   
		   
		   
		
public function advdownloadPdf(Request $res)
{
     ini_set('memory_limit', '512M');

    if (empty($res->id)) {
        return response()->json(['status' => 'ERROR', 'message' => 'Receipt Not found!'], 404); 
    }

    $receiptData = DB::table('adv_payout_txn_report')->where('orderRefNo', $res->id)->first();
    
    if (!$receiptData) {
        return response()->json(['status' => 'ERROR', 'message' => 'No receipt data found for this ID!'], 404); 
    }

    $logoSetting = DB::table('settings')->where('name', 'logo')->first();
    $logo = $logoSetting ? $logoSetting->value : null;

    if ($logo && filter_var($logo, FILTER_VALIDATE_URL)) {
        if (strpos($logo, 'http') === 0) {
            $logoData = base64_encode(file_get_contents($logo));
            $logo = 'data:image/png;base64,' . $logoData; 
        }
    } else {
        $logo = null; 
    }

    $data = [
        'mobile'  => $receiptData->mobileNo,
        'amount'  => $receiptData->txnAmount,
        'account' => $receiptData->accountNo,
        'type'    => $receiptData->txnType,
        'bank'    => $receiptData->bankRefNo,
        'user'    => $receiptData->user_id,
        'accName' => $receiptData->accountHolderName,
        'txndate' => $receiptData->txn_date,
        'orderid' => $receiptData->orderRefNo,
        'bankname'=> $receiptData->bankname,
        'status'  => $receiptData->txnStatus,
        'logo'    => $logo 
    ];

    // Load PDF view
    $pdf = PDF::loadView('users/receipt', $data);
    
    return $pdf->download('receipt.pdf');
}



   
		   
		   
		   
		   
		   
		   
		   
		   
		   
		   
		    
            
            public function dmtdownloadPdf(Request $resq)
            {
                if (empty($resq->id)) {
                    return response()->json(['status' => 'ERROR', 'message' => 'Receipt Not found!'], 404); 
                }
            
                $receiptData = DB::table('dmrtxn')->where('txnid', $resq->id)->first();
                
                
                if (!$receiptData) {
                    return response()->json(['status' => 'ERROR', 'message' => 'No receipt data found for this ID!'], 404); 
                }
          
       
                $data = [
                        
                    'tempid' => $receiptData->tempid,
                    'amount' => $receiptData->amount,
                    'account' => $receiptData->account,
                    'type'    => $receiptData->mode,
                    'status'    => $receiptData->status,
                    'accName' => $receiptData->bname,
                    'txndate' => $receiptData->date,
                    'txnid' => $receiptData->txnid,
                    'utr' => $receiptData->utr
                    
                ];
         
                $pdf = PDF::loadView('users/dmtreceipt', $data);
                return $pdf->download('receipt.pdf');
            }
            
            
              public function aepsdownloadPdf(Request $resq)
            {
                if (empty($resq->id)) {
                    return response()->json(['status' => 'ERROR', 'message' => 'Receipt Not found!'], 404); 
                }
            
                $receiptData = DB::table('dmrtxn')->where('txnid', $resq->id)->first();
                
                
                if (!$receiptData) {
                    return response()->json(['status' => 'ERROR', 'message' => 'No receipt data found for this ID!'], 404); 
                }
          
       
                $data = [
                        
                    'tempid' => $receiptData->tempid,
                    'amount' => $receiptData->amount,
                    'account' => $receiptData->account,
                    'type'    => $receiptData->mode,
                    'status'    => $receiptData->status,
                    'accName' => $receiptData->bname,
                    'txndate' => $receiptData->date,
                    'txnid' => $receiptData->txnid,
                    'utr' => $receiptData->utr
                    
                ];
         
                $pdf = PDF::loadView('users/aepsreceipt', $data);
                return $pdf->download('receipt.pdf');
            }
            
            
            
             public function kycpdf(Request $resq)
            {
                
                if (empty($resq->id)) {
                    return response()->json(['status' => 'ERROR', 'message' => 'kycpdf Not found!'], 404); 
                }
            
                $receiptData = DB::table('kycAaadhaar_details')->where('id', $resq->id)->first();
                
                
                if (!$receiptData) {
                    return response()->json(['status' => 'ERROR', 'message' => 'No kycpdf data found for this ID!'], 404); 
                }
          
       
                $data = [
                        
                    'full_name' => $receiptData->full_name,
                    'dob' => $receiptData->dob,
                    'gender' => $receiptData->gender,
                    'state'    => $receiptData->state,
                    
                    'aadhaar_number'    => $receiptData->aadhaar_number,
                    'country'    => $receiptData->country,
                    'dist'    => $receiptData->dist,
                    'po'    => $receiptData->po,
                    'loc'    => $receiptData->loc,
                    'vtc'    => $receiptData->vtc,
                    'subdist'    => $receiptData->subdist,
                    'street'    => $receiptData->street,
                    'house'    => $receiptData->house,
                    'landmark'    => $receiptData->landmark,
                    'zip'    => $receiptData->zip,
                    'care_of'    => $receiptData->care_of,
                    'profile_image'    => $receiptData->profile_image
                  
                    
                    
                ];  
                
               
           
                $pdf = PDF::loadView('admin/kycpdf', $data);
                return $pdf->download('kycpdf.pdf');
            } 
        
public function printReceipt($txnid)
{
    $txn = DB::table('kycmovetobanktxn')->where('txnid', $txnid)->first();

$logo = DB::table('settings')->where('name', 'logo')->value('value');
    return view('receipt.kycprint', compact('txn', 'logo'));
}



  
}
