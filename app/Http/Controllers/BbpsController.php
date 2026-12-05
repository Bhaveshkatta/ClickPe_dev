<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class BbpsController extends Controller
{
    public function index()
    {
        $result = DB::table('bbps_categories')->orderBy('cat_key', 'asc')->get();
        $uid = session('uid');
        $userData = DB::table('users')->where('id', $uid)->first();
        $data['aepswalletBalance'] = $userData->aepsWallet;
        return view('bbps-new.index', ['results' => $result], $data);
    }
    public function fetch_by_cat($cat_key)
    {
        $catBillers = DB::table('bbps_all_billers')->where('category_key', $cat_key)->orderBy('biller_name', 'asc');
        // dd($catBillers);
        $catBillers = $catBillers->get();
        // return $catBillers;
        $categoryName = $catBillers->first()->category_name;
        $uid = session('uid');
        $userData = DB::table('users')->where('id', $uid)->first();
        $data['aepswalletBalance'] = $userData->aepsWallet;
        return view('bbps-new.billers', ['data' => $catBillers, 'catName' => $categoryName], $data);
    }
    public function get_params($billerId)
    {
        $getDetails = DB::table('bbps_all_billers')->where('id', $billerId)->first();
        // dd($getDetails);
        if ($getDetails->is_available != 1)
            return response()->json(['status' => 'ERROR', 'message' => 'Biller is inactive']);
        return response()->json(['status' => 'SUCCESS', 'view' => view('bbps-new.customParams', ['data' => $getDetails])->render()]);
    }
    // public function fetch_bill(Request $res)
    // {
    //     try {
    //         $data = $res->all();
    //         $getDetails = DB::table('bbps_all_billers')->where('id',$data['billerId'])->first();
    //         $rules = [
    //             'param1' => [],
    //             'param2' => [],
    //             'param3' => [],
    //             'param4' => [],
    //         ];
    //         if ($getDetails->param1 != null) {
    //             if($getDetails->param1_mandatory ==1)
    //             {
    //                 $rules['param1'][] = 'required';
    //                 $rules['param1'][] = 'regex:' . '/'.$getDetails->param1_regex.'/';
    //             }
    //         }
    //         if ($getDetails->param2 != null) {
    //             if($getDetails->param2_mandatory ==1)
    //             {
    //                 $rules['param2'][] = 'required';
    //                 $rules['param2'][] = 'regex:' . '/'.$getDetails->param2_regex.'/';
    //             }
    //         }
    //         if ($getDetails->param3 != null) {
    //             if($getDetails->param3_mandatory ==1)
    //             {
    //                 $rules['param3'][] = 'required';
    //                 $rules['param3'][] = 'regex:' . '/'.$getDetails->param3_regex.'/';
    //             }
    //         }
    //         if ($getDetails->param4 != null) {
    //             if($getDetails->param4_mandatory ==1)
    //             {
    //                 $rules['param4'][] = 'required';
    //                 $rules['param4'][] = 'regex:' . '/'.$getDetails->param4_regex.'/';
    //             }
    //         }
    //         $messages = [
    //             'param1.required' => $getDetails->param1.' is required.',
    //             'param1.regex' => $getDetails->param1_regex.' does not match the required pattern.',
    //             'param2.required' => $getDetails->param2.' is required.',
    //             'param2.regex' => $getDetails->param2_regex.' does not match the required pattern.',
    //             'param3.required' => $getDetails->param3.' is required.',
    //             'param3.regex' => $getDetails->param3_regex.' does not match the required pattern.',
    //             'param4.required' => $getDetails->param4.' is required.',
    //             'param4.regex' => $getDetails->param4_regex.' does not match the required pattern.',
    //         ];

    //         $validator = Validator::make($data, $rules,$messages);
    //         if ($validator->fails()) {
    //             $errors = $validator->errors();
    //             return response()->json(['status'=>'ERROR','info' => $errors,'message' => $errors->first()], 200);
    //         }
    //         $uid = session('uid');

    //         $check = $this->checkservice('bbps',$uid);
    //         if($check->status == 'ERROR')
    //         return response()->json(['status'=>'INFO','message'=>$check->message]);

    //         $txnid = uniqid();
    //         $sendingData = [
    //                             "biller_id" => $getDetails->billerId,
    //                             "param1" => $data['param1']??null,
    //                             "param2" => $data['param2']??null,
    //                             "param3" => $data['param3']??null,
    //                             "param4" => $data['param4']??null,
    //                             "txnid" => $txnid,
    //                             "bid" => $getDetails->id,
    //                             ];
    //                             dd($sendingData);
    //         $api_key = DB::table('settings')->where('name','api_key')->first()->value;
    //         $api_secret = DB::table('settings')->where('name','api_secret')->first()->value;
    //         $url = "https://neelpe.co.in/api/service/v1/bbps/fetchbill";
    //         $headers = ['key: ' . $api_key,'secret: ' . $api_secret];
    //         $response = $this->callApiwithHeader($url,'POST',$sendingData,$headers);
    //         DB::table('test')->insert(['data' => $response]);

    //         $response = json_decode($response);




    //         if($response->status != 'SUCCESS')
    //         {
    //             return response()->json(['status'=>'INFO','message'=>$response->msg]);
    //         }
    //         $billData = $response->data;
    //         session()->put(['fetchDetails' => $billData]);
    //         $paramDetails = $billData->CustomerParamsDetails;
    //         $paramdetails = [];
    //         foreach ($paramDetails as $data) {
    //             $paramdetails[] = ['name' => $data->Name, 'value' => $data->Value];
    //         }
    //         $fetchdata = array(
    //             'reference' => $billData->enquiryReferenceId,
    //             'message' =>$response->msg,
    //             'name' => $billData->CustomerName??'NA',
    //             'billNumber' => $billData->BillNumber,
    //             'paramdetails' => $paramdetails,
    //             'item1' => 'Bill Date',
    //             'item1value' => $billData->BillDate,
    //             'item2' => 'Due Date',
    //             'item2value' => $billData->BillDueDate,
    //             'item3' => 'Amount',
    //             'item3value' => $billData->BillAmount,
    //             'support' => DB::table('settings')->where('name','cemail')->first()->value,
    //             'skey' => $response->skey,
    //         );
    //         return response()->json(['status'=>'SUCCESS','view'=>view('receipt.bbps_bbps_fetch',$fetchdata)->render()]);
    //     }
    //     catch (\Exception $e)
    //     {
    //         return response()->json(['status' => 'ERROR' , 'message' => $e->getMessage()]);
    //     }
    // }


    public function fetch_bill(Request $request)
    {

        try {
            // dd($request);
            $request->validate([
                'param1' => 'required',
                'billerId' => 'required',


            ]);

            $uid = session('uid');

            $check = $this->checkservice('bbps', $uid);

            if ($check->status == 'ERROR') {
                return response()->json([
                    'status' => 'INFO',
                    'message' => $check->message
                ]);
            }

            $number = trim($request->param1);
            $lpgId = trim($request->param2);
            $getDetails = DB::table('bbps_all_billers')
                ->where('id', $request->billerId)
                ->first();
            // dd($getDetails);

            if (!$getDetails) {
                return response()->json([
                    'status' => 'ERROR',
                    'message' => 'Biller not found'
                ]);
            }

            $operator = trim($getDetails->biller_name);

            $apiId = env('SONITECHNO_API_ID');
            $token = env('SONITECHNO_API_TOKEN');
            $spKey = !empty($getDetails->spkey)
                ? trim($getDetails->spkey)
                : null;

            if (!$spKey) {

                // get biller list from api 
                $billerPayload = [
                    "APIID" => $apiId,
                    "Token" => $token,
                    "MethodName" => "billerlist"
                ];

                $curl = curl_init();

                curl_setopt_array($curl, [
                    CURLOPT_URL => "https://sonitechno.in/api/BBPS.aspx",
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_HTTPHEADER => [
                        'Content-Type: application/json'
                    ],
                    CURLOPT_POSTFIELDS => json_encode($billerPayload)
                ]);

                $billerResponse = curl_exec($curl);

                curl_close($curl);

                $billerData = json_decode($billerResponse, true);
                // dd($billerData);

                if (!$billerData || !is_array($billerData)) {

                    return response()->json([
                        'status' => 'ERROR',
                        'message' => 'Unable to fetch biller list'
                    ]);
                }

                foreach ($billerData['data'] as $biller) {

                    if (!isset($biller['Operator'])) {
                        continue;
                    }

                    $dbOperator = strtolower($operator);
                    $apiOperator = strtolower(trim($biller['Operator']));

                    // dd($dbOperator);
                    // dd($apiOperator);

                    $dbOperator = str_replace([
                        '- netc',
                        '(jvvnl)',
                        '(avvnl)',
                        '(pspcl)',
                        '(uppcl)'
                    ], '', $dbOperator);

                    $apiOperator = str_replace([
                        'fastag'
                    ], '', $apiOperator);

                    $dbOperator = trim(preg_replace('/\s+/', ' ', $dbOperator));
                    $apiOperator = trim(preg_replace('/\s+/', ' ', $apiOperator));

                    if (
                        str_contains($apiOperator, $dbOperator) ||
                        str_contains($dbOperator, $apiOperator)
                    ) {
                        $spKey = $biller['SpKey'];
                        break;
                    }
                }
            }

            if (!$spKey) {

                return response()->json([
                    'status' => 'ERROR',
                    'message' => 'Operator not found in biller list'
                ]);
            }
            $isFastag = ($getDetails->category_key == 'C10');
            // dd([
            //     'selected_biller' => $operator,
            //     'matched_spkey' => $spKey
            // ]);

            /*
            |--------------------------------------------------------------------------
            | FASTAG SPECIAL HANDLING
            |
            */

            $clientRefId = $getDetails->billerId ?? 0;

            if (empty($clientRefId)) {
                $clientRefId = 0;
            }

            $optional1 = $isFastag
                ? $number
                : 0;

            $billPayload = [

                "APIID" => $apiId,
                "Token" => $token,
                "MethodName" => "billfetch",

                "clientRefId" => $clientRefId,

                "number" => $number,

                "spKey" => $spKey,

                "telecomCircleID" => 0,

                "optional1" => $optional1,
                "optional2" => $request->param2,
                "optional3" => null,
                "optional4" => null,
                "optional5" => null,
                "optional6" => null,
                "optional7" => null,
                "optional8" => null,
                "optional9" => null
            ];

            // dd($billPayload);

            // dd($billPayload);
            // dd([
            //     'biller_name' => $operator,
            //     'spKey' => $spKey,
            //     'payload' => $billPayload
            // ]);

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL => "https://sonitechno.in/api/BBPS.aspx",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json'
                ],
                CURLOPT_POSTFIELDS => json_encode($billPayload)
            ]);

            $response = curl_exec($curl);

            curl_close($curl);

            DB::table('test')->insert([
                'data' => $response
            ]);

            $billResponse = json_decode($response, true);

            if (!$billResponse) {

                return response()->json([
                    'status' => 'ERROR',
                    'message' => 'Invalid API response'
                ]);
            }

            if (
                !isset($billResponse['status']) ||
                strtolower($billResponse['status']) != 'success'
            ) {

                return response()->json([
                    'status' => 'INFO',
                    'message' => $billResponse['mess'] ?? 'Bill Fetch Failed'
                ]);
            }

            if (!isset($billResponse['data'])) {
                return response()->json([
                    'status' => 'ERROR',
                    'message' => 'Bill data not found'
                ]);
            }

            $apiData = $billResponse['data'];

            session()->put([
                'fetchDetails' => $apiData
            ]);

            $fetchdata = [

                'reference' => $apiData['RequestID'] ?? '',
                'isFastag' => $isFastag,

                'message' => $billResponse['mess'] ?? 'Bill fetched successfully',

                'name' => $apiData['customername'] ?? 'NA',

                'billNumber' => $apiData['billnumber'] ?? '',

                'paramdetails' => [],

                'item1' => 'Bill Date',
                'item1value' => $apiData['billdate'] ?? '',

                'item2' => 'Due Date',
                'item2value' => $apiData['duedate'] ?? '',

                'item3' => 'Amount',
                'item3value' => $apiData['dueamount'] ?? 0,

                'support' => DB::table('settings')
                    ->where('name', 'cemail')
                    ->first()->value,

                'skey' => $spKey
            ];

            return response()->json([
                'status' => 'SUCCESS',
                'view' => view(
                    'receipt.bbps_bbps_fetch',
                    $fetchdata
                )->render()
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status' => 'ERROR',
                'message' => $e->getMessage()
            ]);
        }
    }
    public function syncApiBillers()
    {
        $payload = [
            "APIID" => "AP90373",
            "Token" => "97b537ac-696f-4e28-95fb-d23935cf27e7",
            "MethodName" => "billerlist"
        ];

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://sonitechno.in/api/BBPS.aspx",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ]);

        $response = curl_exec($curl);

        curl_close($curl);

        $result = json_decode($response, true);

        // dd($result);
        if (
            !isset($result['status']) ||
            strtolower($result['status']) != 'success'
        ) {
            return $result;
        }

        DB::table('api_billers26')->truncate();

        foreach ($result['data'] as $biller) {

            DB::table('api_billers26')->insert([

                'service_type' => $biller['ServiceType'] ?? null,

                'operator_name' => trim($biller['Operator'] ?? ''),

                'spkey' => $biller['SpKey'] ?? null,

                'is_bill_fetch' => $biller['IsBillFetch'] ?? null,

                'bill_updation' => $biller['BillUpdation'] ?? null,

                'biller_id' => $biller['BillerId'] ?? null,

                'is_biller_available' => $biller['IsBillerAvailable'] ?? null,

                'label_data' => json_encode(
                    $biller['LabelData'] ?? []
                ),

                'raw_json' => json_encode($biller),

                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        return "Total Inserted : " . count($result['data']);
    }



    // public function pay_bill(Request $res)
    // {
    //     /* try {*/
    //     $data = $res->all();
    //     $getDetails = DB::table('bbps_all_billers')->where('id', $data['billerId'])->first();
    //     $rules = [
    //         'param1' => [],
    //         'param2' => [],
    //         'param3' => [],
    //         'param4' => [],
    //         'amount' => ['required', 'gt:0'],
    //         'skey' => [],
    //     ];
    //     if ($getDetails->param1 != null) {
    //         if ($getDetails->param1_mandatory == 1) {
    //             $rules['param1'][] = 'required';
    //             $rules['param1'][] = 'regex:' . '/' . $getDetails->param1_regex . '/';
    //         }
    //     }
    //     if ($getDetails->param2 != null) {
    //         if ($getDetails->param2_mandatory == 1) {
    //             $rules['param2'][] = 'required';
    //             $rules['param2'][] = 'regex:' . '/' . $getDetails->param2_regex . '/';
    //         }
    //     }
    //     if ($getDetails->param3 != null) {
    //         if ($getDetails->param3_mandatory == 1) {
    //             $rules['param3'][] = 'required';
    //             $rules['param3'][] = 'regex:' . '/' . $getDetails->param3_regex . '/';
    //         }
    //     }
    //     if ($getDetails->param4 != null) {
    //         if ($getDetails->param4_mandatory == 1) {
    //             $rules['param4'][] = 'required';
    //             $rules['param4'][] = 'regex:' . '/' . $getDetails->param4_regex . '/';
    //         }
    //     }
    //     $messages = [
    //         'param1.required' => $getDetails->param1 . ' is required.',
    //         'param1.regex' => $getDetails->param1_regex . ' does not match the required pattern.',
    //         'param2.required' => $getDetails->param2 . ' is required.',
    //         'param2.regex' => $getDetails->param2_regex . ' does not match the required pattern.',
    //         'param3.required' => $getDetails->param3 . ' is required.',
    //         'param3.regex' => $getDetails->param3_regex . ' does not match the required pattern.',
    //         'param4.required' => $getDetails->param4 . ' is required.',
    //         'param4.regex' => $getDetails->param4_regex . ' does not match the required pattern.',
    //     ];
    //     $validator = Validator::make($data, $rules, $messages);
    //     if ($validator->fails()) {
    //         $errors = $validator->errors();
    //         return response()->json(['status' => 'ERROR', 'info' => $errors, 'message' => $errors->first()], 200);
    //     }
    //     $amount = $res->amount;
    //     $uid = session('uid');
    //     $user = DB::table('users')->where('id', $uid)->first();
    //     $check = $this->checkservice('bbps', $uid);
    //     if ($check->status == 'ERROR')
    //         return response()->json(['status' => 'INFO', 'message' => $check->message]);
    //     $wallet = $this->checkwallet($uid);
    //     if ($wallet < $amount)
    //         return response()->json(['status' => 'ERROR', 'message' => 'Insufficient fund in your wallet please recharge your wallet!!'], 200);
    //     $opid = DB::table('bbps_categories')->where('cat_key', $getDetails->category_key)->pluck('id')[0];
    //     $commission = DB::table('bbps')->where('package', $user->package)->where('opid', $opid)->first();
    //     $commissionAmount = 0;
    //     if ($commission != null || $commission != "") {
    //         if ($commission->percent == 1)
    //             $commissionAmount = $amount * ($commission->amount / 100);
    //         else
    //             $commissionAmount = $commission->amount;
    //     }

    //     $tds = DB::table('settings')->where('name', 'tds')->first()->value;
    //     if ($tds > 0) {
    //         $commissionAmount = ($commissionAmount * $tds) / 100;
    //     }



    //     $temptxnid = 'BBPS' . rand(1000000000, 9999999999);



    //     #Transaction entry



    //     #api call
    //     // $api_key = DB::table('settings')->where('name','api_key')->first()->value;
    //     // $url = 'https://neelpe.co.in/api/service/v1/bbps/v2/pay_bill';
    //     // $sendinDdata = array(
    //     //     "biller_id" => $getDetails->billerId,
    //     //     "param1" => $data['param1']??null,
    //     //     "param2" => $data['param2']??null,
    //     //     "param3" => $data['param3']??null,
    //     //     "param4" => $data['param4']??null,
    //     //     "txnid" => $temptxnid,
    //     //     "api_key" => $api_key,
    //     //     "skey" => $data['skey']??null,
    //     //     "amount" => $data['amount']
    //     //     );

    //     // $response = $this->callApi($url,'POST',json_encode($sendinDdata),'p');
    //     #failure response 
    //     /* $response = '{"status":"FAILED","msg":"Calculation configuration issue","txnid":"BBPS4287709606","data":{"uid":73,"bid":546,"txnid":"BBPS4287709606","amount":1,"commission":"1","status":"FAILED","date":"2023-12-04 08:06:41","id":1862,"response":"{\"statuscode\":\"ISE\",\"actcode\":null,\"status\":\"Calculation configuration issue\",\"data\":null,\"timestamp\":\"2023-12-04 13:36:42\",\"ipay_uuid\":\"h0069ac44283-8a14-4b80-89f4-6d38671ca735-ELcPfBN0pEuh\",\"orderid\":null,\"environment\":\"LIVE\",\"internalCode\":null}","msg":"Calculation configuration issue"}}';*/
    //     #success response
    //     /*$response = '{"status":"SUCCESS","msg":"Transaction Successful","txnid":"BBPS4592918907","data":{"uid":73,"bid":546,"txnid":"BBPS4592918907","amount":"332.00","commission":"1","status":"SUCCESS","date":"2023-12-04 10:09:07","id":1865,"response":"{\"statuscode\":\"TXN\",\"actcode\":null,\"status\":\"Transaction Successful\",\"data\":{\"externalRef\":\"BBPS4592918907\",\"poolReferenceId\":\"1231204153908FKJPU\",\"txnValue\":\"332.00\",\"txnReferenceId\":\"TJ01333803390895B72A\",\"pool\":{\"account\":\"8094947450\",\"openingBal\":\"1515.55\",\"mode\":\"DR\",\"amount\":\"330.70\",\"closingBal\":\"1184.85\"},\"billerDetails\":{\"name\":\"TP Central Odisha Distribution Ltd.\",\"account\":\"202S03695536\"},\"billDetails\":{\"CustomerName\":\" RAMESHA PARIDA\",\"BillNumber\":\"202311182312202S03695536\",\"BillPeriod\":\"1\",\"BillDate\":\"18\\\/11\\\/2023\",\"BillDueDate\":\"28\\\/11\\\/2023\",\"BillAmount\":\"332.00\",\"CustomerParamsDetails\":[{\"Name\":\"Consumer Id\",\"Value\":\"202S03695536\"}],\"AdditionalDetails\":null}},\"timestamp\":\"2023-12-04 15:39:10\",\"ipay_uuid\":\"h0689ac46e4c-0862-4388-8812-60a96dac1bcf-mlrQzxBnbvtH\",\"orderid\":\"1231204153908FKJPU\",\"environment\":\"LIVE\"}","msg":"Transaction Successful"}}';*/

    //     $api_key = DB::table('settings')->where('name', 'api_key')->first()->value;
    //     $api_secret = DB::table('settings')->where('name', 'api_secret')->first()->value;
    //     $sendingData = [
    //         "biller_id" => $getDetails->billerId,
    //         "param1" => $data['param1'] ?? null,
    //         "param2" => $data['param2'] ?? null,
    //         "param3" => $data['param3'] ?? null,
    //         "param4" => $data['param4'] ?? null,
    //         "txnid" => $temptxnid,
    //         "skey" => $data['skey'] ?? null,
    //         "amount" => $data['amount'],
    //         "bid" => $getDetails->id,
    //     ];


    //     $txnEntry = array(
    //         'uid' => $uid,
    //         'txnid' => $temptxnid,
    //         'status' => 'PENDING',
    //         'amount' => $amount,
    //         'response' => '',
    //         'canumber' => $data['param1'] ?? null,
    //         'boperator' => $getDetails->id,
    //         "req" => json_encode($sendingData),
    //     );
    //     $this->insertdata('bbpstxn', $txnEntry);
    //     #debit section
    //     $this->debitEntry($uid, 'BBPS', $temptxnid, $amount);



    //     $url = "https://neelpe.co.in/api/service/v1/bbps/pay";
    //     $headers = ['key: ' . $api_key, 'secret: ' . $api_secret];
    //     $response = $this->callApiwithHeader($url, 'POST', $sendingData, $headers);

    //     DB::table('test')->insert(['data' => $response]);


    //     $response = json_decode($response);



    //     /* $fetchData = session()->get('fetchDetails') ?? [];
    //      $paramdetails = [];
    //      foreach ($fetchData->CustomerParamsDetails as $data) {
    //          $paramdetails[] = ['name' => $data->Name, 'value' => $data->Value];
    //      }*/



    //     $fetchData = session()->get('fetchDetails') ?? [];
    //     $paramdetails = [];

    //     // Check if $fetchData is an array and has 'CustomerParamsDetails' key
    //     if (is_array($fetchData) && isset($fetchData['CustomerParamsDetails'])) {
    //         foreach ($fetchData['CustomerParamsDetails'] as $data) {
    //             $paramdetails[] = ['name' => $data['Name'], 'value' => $data['Value']];
    //         }
    //     } elseif (is_object($fetchData) && isset($fetchData->CustomerParamsDetails)) {
    //         foreach ($fetchData->CustomerParamsDetails as $data) {
    //             $paramdetails[] = ['name' => $data->Name, 'value' => $data->Value];
    //         }
    //     }



    //     if ($response->status == 'SUCCESS') {
    //         # data to be updated 
    //         $updateData = array(
    //             'status' => $response->status,
    //             'response' => json_encode($response),
    //         );
    //         DB::table('bbpstxn')->where('txnid', $temptxnid)->update($updateData);
    //         $this->creditEntry($uid, 'BBPS-COMMISSION', $temptxnid, $commissionAmount);
    //         $this->distributeComm($uid, 'BBPS-COMMISSION', 'bbps', $amount, $temptxnid, $opid);
    //         $data = array(
    //             'date' => Carbon::now()->format('Y-m-d H:i:s'),
    //             'name' => $fetchData->CustomerName ?? 'NA',
    //             'paramdetails' => $paramdetails,
    //             'txnid' => $response->txnid,
    //             'status' => $response->status,
    //             'message' => $response->msg,
    //             'item1' => 'BBPS',
    //             'item2' => 'BBPS-COMMISSION',
    //             'amount1' => $amount,
    //             'amount2' => $commissionAmount,
    //             'total' => $amount - $commissionAmount,
    //             'support' => DB::table('settings')->where('name', 'cemail')->first()->value,
    //         );
    //         return response()->json(['status' => 'SUCCESS', 'view' => view('receipt.bbps_new', $data)->render(), 'closing' => $wallet + $commissionAmount - $amount], 200);
    //     } else {
    //         $updateData = array(
    //             'status' => $response->status,
    //             'response' => json_encode($response),
    //         );
    //         DB::table('bbpstxn')->where('txnid', $temptxnid)->update($updateData);
    //         $this->creditEntry($uid, 'BBPS-REFUND', $temptxnid, $amount);
    //         return response()->json(['status' => $response->status, 'message' => $response->msg]);
    //     }
    //     /* }*/
    //     /* catch (\Exception $e)
    //      {
    //          return response()->json(['status' => 'ERROR' , 'message' => $e->getMessage()]);
    //      }*/
    // }

    // public function pay_bill(Request $res)
    // {
    //     try {
    //         dd($res->all());

    //         $data = $res->all();

    //         $getDetails = DB::table('bbps_all_billers')
    //             ->where('id', $data['billerId'])
    //             ->first();

    //         if (!$getDetails) {
    //             return response()->json([
    //                 'status' => 'ERROR',
    //                 'message' => 'Biller not found'
    //             ]);
    //         }

    //         $amount = $data['amount'];

    //         $uid = session('uid');

    //         $wallet = $this->checkwallet($uid);

    //         if ($wallet < $amount) {
    //             return response()->json([
    //                 'status' => 'ERROR',
    //                 'message' => 'Insufficient Balance'
    //             ]);
    //         }

    //         $temptxnid = 'BBPS' . rand(1000000000, 9999999999);

    //         $this->debitEntry(
    //             $uid,
    //             'BBPS',
    //             $temptxnid,
    //             $amount
    //         );

    //         $isFastag = ($getDetails->category_key == 'C10');

    //         $clientRefId = !empty($getDetails->billerId)
    //             ? $getDetails->billerId
    //             : 0;

    //         $payload = [

    //             "APIID" => env('SONITECHNO_API_ID'),

    //             "Token" => env('SONITECHNO_API_TOKEN'),

    //             "MethodName" => "billpay",

    //             "clientRefId" => $clientRefId,

    //             "Amount" => $amount,

    //             "number" => $data['param1'] ?? null,

    //             "spKey" => $data['skey'] ?? null,

    //             "telecomCircleID" => 0,

    //             "optional1" => $isFastag
    //                 ? ($data['param1'] ?? null)
    //                 : 0,

    //             "optional2" => null,
    //             "optional3" => null,
    //             "optional4" => null,
    //             "optional5" => null,
    //             "optional6" => null,
    //             "optional7" => null,
    //             "optional8" => null,
    //             "optional9" => null
    //         ];

    //         $curl = curl_init();

    //         curl_setopt_array($curl, [
    //             CURLOPT_URL => "https://sonitechno.in/api/BBPS.aspx",
    //             CURLOPT_RETURNTRANSFER => true,
    //             CURLOPT_POST => true,
    //             CURLOPT_SSL_VERIFYPEER => false,
    //             CURLOPT_SSL_VERIFYHOST => false,
    //             CURLOPT_HTTPHEADER => [
    //                 'Content-Type: application/json'
    //             ],
    //             CURLOPT_POSTFIELDS => json_encode($payload)
    //         ]);

    //         $response = curl_exec($curl);

    //         curl_close($curl);

    //         DB::table('test')->insert([
    //             'data' => json_encode([
    //                 'request' => $payload,
    //                 'response' => $response
    //             ])
    //         ]);

    //         $response = json_decode($response);

    //         if (
    //             isset($response->status) &&
    //             strtolower($response->status) == 'success'
    //         ) {

    //             DB::table('bbpstxn')->insert([
    //                 'uid' => $uid,
    //                 'txnid' => $temptxnid,
    //                 'status' => $response->data->status ?? 'Pending',
    //                 'amount' => $amount,
    //                 'response' => json_encode($response),
    //                 'canumber' => $data['param1'] ?? '',
    //                 'boperator' => $getDetails->id,
    //                 'created_at' => now()
    //             ]);

    //             return response()->json([
    //                 'status' => 'SUCCESS',
    //                 'message' => $response->data->mess ?? 'Bill Payment Successful',
    //                 'txnid' => $response->data->TransactionID ?? $temptxnid,
    //                 'operator_txnid' => $response->data->OperatorTransactionId ?? '',
    //                 'data' => $response->data
    //             ]);
    //         }

    //         $this->creditEntry(
    //             $uid,
    //             'BBPS-REFUND',
    //             $temptxnid,
    //             $amount
    //         );

    //         return response()->json([
    //             'status' => 'ERROR',
    //             'message' => $response->mess ?? 'Payment Failed'
    //         ]);

    //     } catch (\Exception $e) {

    //         return response()->json([
    //             'status' => 'ERROR',
    //             'message' => $e->getMessage()
    //         ]);
    //     }
    // }



    // public function pay_bill(Request $res)
    // {

    //     try {
    //         $data = $res->all();
    //         // dd($data);
    //         $spKey = null;

    //         // if spKey in FatchBill Data
    //         if (!empty($data['skey'])) {

    //             $spKey = $data['skey'];

    //         } else {

    //             // spKey not in Fatch Bill data Take to the Table
    //             $biller = DB::table('bbps_all_billers')
    //                 ->where('id', $res->billerId)
    //                 ->first();

    //             if (!$biller) {
    //                 return response()->json([
    //                     'status' => 'ERROR',
    //                     'message' => 'Biller not found'
    //                 ]);
    //             }

    //             $spKey = $biller->spkey;
    //         }
    //         // dd($data);

    //         $getDetails = DB::table('bbps_all_billers')
    //             ->where('id', $data['billerId'])
    //             ->first();

    //         if (!$getDetails) {
    //             return response()->json([
    //                 'status' => 'ERROR',
    //                 'message' => 'Biller not found'
    //             ]);
    //         }

    //         $amount = (float) $data['amount'];

    //         $uid = session('uid');

    //         $wallet = $this->checkwallet($uid);

    //         if ($wallet < $amount) {
    //             return response()->json([
    //                 'status' => 'ERROR',
    //                 'message' => 'Insufficient Balance'
    //             ]);
    //         }

    //         $temptxnid = 'BBPS' . rand(1000000000, 9999999999);

    //         $isFastag = ($getDetails->category_key == 'C10');

    //         // $clientRefId = !empty($getDetails->billerId)
    //         //     ? $getDetails->billerId
    //         //     : 0;
    //         $clientRefId = $temptxnid;


    // // dd($clientRefId);
    //         $payload = [
    //             "APIID" => env('SONITECHNO_API_ID'),
    //             "Token" => env('SONITECHNO_API_TOKEN'),
    //             "MethodName" => "billpay",
    //             "clientRefId" => $clientRefId,
    //             "Amount" => $amount,
    //             "number" => $data['param1'] ?? null,
    //             "spKey" => $spKey,
    //             "telecomCircleID" => 0,
    //             "optional1" => $isFastag ? ($data['param1'] ?? null) : 0,
    //             "optional2" => null,
    //             "optional3" => null,
    //             "optional4" => null,
    //             "optional5" => null,
    //             "optional6" => null,
    //             "optional7" => null,
    //             "optional8" => null,
    //             "optional9" => null
    //         ];
    //         // dd($payload);

    //         $curl = curl_init();

    //         curl_setopt_array($curl, [
    //             CURLOPT_URL => "https://sonitechno.in/api/BBPS.aspx",
    //             CURLOPT_RETURNTRANSFER => true,
    //             CURLOPT_POST => true,
    //             CURLOPT_SSL_VERIFYPEER => false,
    //             CURLOPT_SSL_VERIFYHOST => false,
    //             CURLOPT_HTTPHEADER => [
    //                 'Content-Type: application/json'
    //             ],
    //             CURLOPT_POSTFIELDS => json_encode($payload)
    //         ]);

    //         $response = curl_exec($curl);

    //         if ($response === false) {

    //             $curlError = curl_error($curl);

    //             curl_close($curl);

    //             return response()->json([
    //                 'status' => 'ERROR',
    //                 'message' => $curlError
    //             ]);
    //         }

    //         curl_close($curl);

    //         DB::table('test')->insert([
    //             'data' => json_encode([
    //                 'request' => $payload,
    //                 'response' => $response
    //             ])
    //         ]);
    //         $user = DB::table('users')->where('id', $uid)->first();

    //         $response = json_decode($response);

    //         $apiStatus = strtolower($response->status ?? '');
    //         $txnStatus = strtolower($response->data->status ?? '');

    //         if (
    //             $apiStatus == 'success'
    //             &&
    //             $txnStatus != 'failed'
    //         ) {

    //             $this->debitEntry(
    //                 $uid,
    //                 'BBPS',
    //                 $temptxnid,
    //                 $amount
    //             );
    //             $commission = 0;
    //             $this->creditEntry(
    //                 $uid,
    //                 'BBPS COMMISSION',
    //                 $temptxnid,
    //                 $commission
    //             );

    //             DB::table('bbpstxn')->insert([
    //                 'uid' => $uid,
    //                 'txnid' => $temptxnid,
    //                 'status' => $response->data->status ?? 'Pending',
    //                 'amount' => $amount,
    //                 'response' => json_encode($response),
    //                 'canumber' => $data['param1'] ?? '',
    //                 'boperator' => $getDetails->id,
    //                 'date' => now(),
    //                 'displayName' => $user->name,
    //             ]);
    //             $receiptData = [
    //                 'date' => now()->format('Y-m-d H:i:s'),
    //                 'name' => $response->data->customername
    //                     ?? $response->data->CustomerName
    //                     ?? $data['param1']
    //                     ?? 'NA',
    //                 'paramdetails' => [],
    //                 'txnid' => $response->data->TransactionID ?? $temptxnid,
    //                 'status' => $response->data->status ?? 'Pending',
    //                 'item1' => $biller->biller_name ?? 'BBPS BILL PAYMENT',
    //                 'item2' => 'COMMISSION',
    //                 'amount1' => $amount,
    //                 'amount2' => $commission,
    //                 'total' => $amount - $commission,
    //                 'support' => DB::table('settings')
    //                     ->where('name', 'cemail')
    //                     ->value('value')
    //             ];

    //             return response()->json([
    //                 'status' => 'SUCCESS',
    //                 'message' => $response->data->mess ?? 'Bill Payment Successful',
    //                 'view' => view('receipt.bbps_new', $receiptData)->render(),
    //                 'txnid' => $response->data->TransactionID ?? $temptxnid,
    //                 'operator_txnid' => $response->data->OperatorTransactionId ?? ''
    //             ]);
    //         }

    //         DB::table('bbpstxn')->insert([
    //             'uid' => $uid,
    //             'txnid' => $temptxnid,
    //             'status' => $response->data->status ?? 'FAILED',
    //             'amount' => $amount,
    //             'response' => json_encode($response),
    //             'canumber' => $data['param1'] ?? '',
    //             'boperator' => $getDetails->id,
    //             'date' => now()

    //         ]);

    //         return response()->json([
    //             'status' => 'ERROR',
    //             'message' => $response->data->mess
    //                 ?? $response->mess
    //                 ?? 'Payment Failed'
    //         ]);

    //     } catch (\Exception $e) {

    //         return response()->json([
    //             'status' => 'ERROR',
    //             'message' => $e->getMessage()
    //         ]);
    //     }
    // }

//     public function pay_bill(Request $res)
//     {
//         try {

//             $data = $res->all();

//             $spKey = null;

//             // ==========================
//             // Get SP Key
//             // ==========================
//             if (!empty($data['skey'])) {

//                 $spKey = $data['skey'];

//             } else {

//                 $biller = DB::table('bbps_all_billers')
//                     ->where('id', $res->billerId)
//                     ->first();

//                 if (!$biller) {

//                     return response()->json([
//                         'status' => 'ERROR',
//                         'message' => 'Biller not found'
//                     ]);
//                 }

//                 $spKey = $biller->spkey;
//             }

//             // ==========================
//             // Get Biller Details
//             // ==========================
//             $getDetails = DB::table('bbps_all_billers')
//                 ->where('id', $data['billerId'])
//                 ->first();

//             if (!$getDetails) {

//                 return response()->json([
//                     'status' => 'ERROR',
//                     'message' => 'Biller not found'
//                 ]);
//             }

//             $amount = (float) $data['amount'];

//             $uid = session('uid');

//             $wallet = $this->checkwallet($uid);

//             if ($wallet < $amount) {

//                 return response()->json([
//                     'status' => 'ERROR',
//                     'message' => 'Insufficient Balance'
//                 ]);
//             }

//             $user = DB::table('users')
//                 ->where('id', $uid)
//                 ->first();

//             $temptxnid = 'BBPS' . rand(1000000000, 9999999999);

//             $isFastag = ($getDetails->category_key == 'C10');

//             $payload = [

//                 "APIID" => env('SONITECHNO_API_ID'),
//                 "Token" => env('SONITECHNO_API_TOKEN'),
//                 "MethodName" => "billpay",
//                 "clientRefId" => $temptxnid,
//                 "Amount" => $amount,
//                 "number" => $data['param1'] ?? null,
//                 "spKey" => $spKey,
//                 "telecomCircleID" => 0,
//                 "optional1" => $isFastag ? ($data['param1'] ?? null) : 0,
//                 "optional2" => null,
//                 "optional3" => null,
//                 "optional4" => null,
//                 "optional5" => null,
//                 "optional6" => null,
//                 "optional7" => null,
//                 "optional8" => null,
//                 "optional9" => null
//             ];

//             $curl = curl_init();

//             curl_setopt_array($curl, [

//                 CURLOPT_URL => "https://sonitechno.in/api/BBPS.aspx",
//                 CURLOPT_RETURNTRANSFER => true,
//                 CURLOPT_POST => true,
//                 CURLOPT_SSL_VERIFYPEER => false,
//                 CURLOPT_SSL_VERIFYHOST => false,
//                 CURLOPT_HTTPHEADER => [
//                     'Content-Type: application/json'
//                 ],
//                 CURLOPT_POSTFIELDS => json_encode($payload)

//             ]);

//             $response = curl_exec($curl);

//             if ($response === false) {

//                 $curlError = curl_error($curl);

//                 curl_close($curl);

//                 return response()->json([
//                     'status' => 'ERROR',
//                     'message' => $curlError
//                 ]);
//             }

//             curl_close($curl);

//             // ==========================
//             // Save Request/Response
//             // ==========================
//             $response = json_decode($response);

//             DB::table('test')->insert([
//                 'data' => json_encode([
//                     'request' => $payload,
//                     'response' => $response
//                 ])
//             ]);


//             $apiStatus = strtolower($response->status ?? '');

//             $txnStatus = strtolower($response->data->status ?? '');

//             /*
//             ============================================
//             PART-2 
//             ============================================
//             */
//             if ($apiStatus == 'success' && $txnStatus != 'failed') {

//                 DB::beginTransaction();

//                 try {
//                      // Save transaction first
//                     DB::table('bbpstxn')->insert([
//                         'uid' => $uid,
//                         'txnid' => $response->data->TransactionID ?? $temptxnid,
//                         'status' => $response->data->status ?? 'Success',
//                         'amount' => $amount,
//                         'response' => json_encode($response),
//                         'canumber' => $data['param1'] ?? '',
//                         'boperator' => $getDetails->id,
//                         'date' => now(),
//                         'displayName' => substr($user->name ?? '')
//                     ]);

//                    $opid = DB::table('bbps_categories')
//     ->where('cat_key', $getDetails->category_key)
//     ->value('id');

// $commissionData = DB::table('bbps')
//     ->where('package', $user->package)
//     ->where('opid', $opid)
//     ->first();

// $commission = 0;

// if ($commissionData) {
//     if ($commissionData->percent == 1) {
//         $commission = $amount * ($commissionData->amount / 100);
//     } else {
//         $commission = $commissionData->amount;
//     }
// }

// $commission = round((float) $commission, 2);

//     // $txnid = $response->data->TransactionID ?? $temptxnid;
                    
//         //              $this->updateData(
//         //     'wallet',
//         //     'txnid',
//         //     $tempTxnid,
//         //     ['txnid' => $txnid]
//         // );

//                     // Wallet Debit
//                     $this->debitEntry(
//                         $uid,
//                         'BBPS',
//                         $response->data->TransactionID ?? $temptxnid,
//                         $amount
//                     );

//                     // Commission
//                     // $this->creditEntry(
//                     //     $uid,
//                     //     'BBPS COMMISSION',
//                     //     $response->data->TransactionID ?? $temptxnid,
//                     //     $commission
//                     // );

//                     // DB::commit();

//                     // ==========================
// // User Commission
// // ==========================
// $this->creditEntry(
//     $uid,
//     'BBPS COMMISSION',
//     $response->data->TransactionID ?? $temptxnid,
//     $commission
// );

// // ==========================
// // Parent / Owner Commission
// // ==========================
// $this->distributeComm(
//     $uid,
//     'BBPS',
//     'bbps',
//     $amount,
//     $response->data->TransactionID ?? $temptxnid,
//     $opid
// );

// DB::commit();

//                 } catch (\Exception $e) {

//                     DB::rollBack();

//                     // Error Log
//                     DB::table('test')->insert([
//                         'data' => json_encode([
//                             'type' => 'BBPS SAVE ERROR',
//                             'txnid' => $temptxnid,
//                             'message' => $e->getMessage(),
//                             'line' => $e->getLine(),
//                             'file' => $e->getFile(),
//                             'response' => $response
//                         ])
//                     ]);

//                     return response()->json([
//                         'status' => 'ERROR',
//                         'message' => $e->getMessage()
//                     ]);
//                 }

//                 $receiptData = [

//                     'date' => now()->format('Y-m-d H:i:s'),

//                     'name' => $response->data->customername
//                         ?? $response->data->CustomerName
//                         ?? $user->name
//                         ?? 'NA',

//                     'paramdetails' => [],

//                     'txnid' => $response->data->TransactionID ?? $temptxnid,

//                     'status' => $response->data->status ?? 'Success',

//                     'item1' => $biller->biller_name ?? 'BBPS BILL PAYMENT',

//                     'item2' => 'COMMISSION',

//                     'amount1' => $amount,

//                     'amount2' => $commission,

//                     'total' => $amount - $commission,

//                     'support' => DB::table('settings')
//                         ->where('name', 'cemail')
//                         ->value('value')

//                 ];

//                 return response()->json([

//                     'status' => 'SUCCESS',

//                     'message' => $response->data->mess
//                         ?? 'Bill Payment Successful',

//                     'view' => view('receipt.bbps_new', $receiptData)->render(),

//                     'txnid' => $response->data->TransactionID ?? $temptxnid,

//                     'operator_txnid' => $response->data->OperatorTransactionId ?? ''

//                 ]);

//             }


//             // ==========================
// // FAILED
// // ==========================

//             DB::table('bbpstxn')->insert([

//                 'uid' => $uid,

//                 'txnid' => $response->data->TransactionID ?? $temptxnid,

//                 'status' => $response->data->status ?? 'FAILED',

//                 'amount' => $amount,

//                 'response' => json_encode($response),

//                 'canumber' => $data['param1'] ?? '',

//                 'boperator' => $getDetails->id,

//                 'date' => now(),

//                 'displayName' => substr($user->name ?? '', 0, 255)

//             ]);

//             return response()->json([

//                 'status' => 'ERROR',

//                 'message' => $response->data->mess
//                     ?? $response->mess
//                     ?? 'Payment Failed'

//             ]);

//         } catch (\Exception $e) {

//             DB::table('test')->insert([

//                 'data' => json_encode([

//                     'type' => 'BBPS MAIN ERROR',

//                     'message' => $e->getMessage(),

//                     'line' => $e->getLine(),

//                     'file' => $e->getFile()

//                 ])

//             ]);

//             return response()->json([

//                 'status' => 'ERROR',

//                 'message' => $e->getMessage()

//             ]);

//         }
//     }


public function pay_bill(Request $res)
{
    $data = $res->all();

    $temptxnid = 'BBPS' . rand(1000000000, 9999999999);
    $txnId = $temptxnid;

    $payload = null;
    $rawResponse = null;
    $response = null;
    $getDetails = null;
    $user = null;
    $amount = 0;
    $bbpstxnId = null;
    $dbTransactionStarted = false;

    /*
    | Error Logger
    */
    $logError = function ($type, $message, $extra = []) use (
        &$payload,
        &$rawResponse,
        &$txnId
    ) {
        try {
            DB::table('test')->insert([
                'data' => json_encode([
                    'type' => $type,
                    'txnid' => $txnId,
                    'message' => $message,
                    'request' => $payload,
                    'raw_response' => $rawResponse,
                    'extra' => $extra,
                    'time' => date('Y-m-d H:i:s')
                ])
            ]);
        } catch (\Throwable $logException) {
            // if logging fail original error preserve.
        }
    };

    try {
        // 1. Get SP Key
        $spKey = null;

        if (!empty($data['skey'])) {
            $spKey = $data['skey'];
        } else {
            $biller = DB::table('bbps_all_billers')
                ->where('id', $res->billerId)
                ->first();
            if (!$biller) {
                return response()->json([
                    'status' => 'ERROR',
                    'message' => 'Biller not found'
                ]);
            }
            $spKey = $biller->spkey;
        }
        // 2. Get Biller Details
        $getDetails = DB::table('bbps_all_billers')
            ->where('id', $data['billerId'] ?? null)
            ->first();

        if (!$getDetails) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Biller not found'
            ]);
        }
        // 3. Get Amount, UID, Wallet

        if (
            !isset($data['amount']) ||
            !is_numeric($data['amount']) ||
            (float) $data['amount'] <= 0
        ) {
            throw new \Exception('Invalid bill amount');
        }

        $amount = (float) $data['amount'];
        $uid = session('uid');

        if (empty($uid)) {
            throw new \Exception('User session expired. Please login again.');
        }

        $wallet = $this->checkwallet($uid);
        if ($wallet < $amount) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Insufficient Balance'
            ]);
        }
        // 4. Get User
        $user = DB::table('users')
            ->where('id', $uid)
            ->first();

        if (!$user) {
            throw new \Exception('User not found');
        }

        // 5. FASTag Check
        $isFastag = ($getDetails->category_key == 'C10');

        // 6. Prepare API Payload
        $payload = [
            'APIID' => env('SONITECHNO_API_ID'),
            'Token' => env('SONITECHNO_API_TOKEN'),
            'MethodName' => 'billpay',
            'clientRefId' => $temptxnid,
            'Amount' => $amount,
            'number' => $data['param1'] ?? null,
            'spKey' => $spKey,
            'telecomCircleID' => 0,
            'optional1' => $isFastag
                ? ($data['param1'] ?? null)
                : 0,
            'optional2' => null,
            'optional3' => null,
            'optional4' => null,
            'optional5' => null,
            'optional6' => null,
            'optional7' => null,
            'optional8' => null,
            'optional9' => null
        ];
        // 7. Call BBPS API

        $curl = curl_init();

        if ($curl === false) {
            throw new \Exception('Unable to initialize cURL');
        }

        curl_setopt_array($curl, [

            CURLOPT_URL => 'https://sonitechno.in/api/BBPS.aspx',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_CONNECTTIMEOUT => 20,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => json_encode($payload)

        ]);

        $rawResponse = curl_exec($curl);

        $curlError = curl_error($curl);

        $httpCode = curl_getinfo(
            $curl,
            CURLINFO_HTTP_CODE
        );

        curl_close($curl);

        // 8. cURL Error

        if ($rawResponse === false) {
            $logError('BBPS CURL ERROR', $curlError, [
                'http_code' => $httpCode
            ]);
            return response()->json([
                'status' => 'ERROR',
                'message' => 'BBPS API connection error: ' . $curlError,
                'txnid' => $temptxnid
            ]);
        }
        // 9. Save API Response Immediately

        DB::table('test')->insert([
            'data' => json_encode([
                'type' => 'BBPS API RESPONSE',
                'txnid' => $temptxnid,
                'http_code' => $httpCode,
                'request' => $payload,
                'raw_response' => $rawResponse,
                'time' => date('Y-m-d H:i:s')
            ])
        ]);

        // =========================================
        // 10. Decode API Response
        // =========================================

        $response = json_decode($rawResponse);

        if (
            json_last_error() !== JSON_ERROR_NONE ||
            !is_object($response)
        ) {

            $logError(
                'BBPS INVALID JSON',
                json_last_error_msg(),
                ['http_code' => $httpCode]
            );

            return response()->json([
                'status' => 'ERROR',
                'message' => 'Invalid response received from BBPS API',
                'txnid' => $temptxnid
            ]);
        }

        $apiStatus = strtolower(
            trim((string) ($response->status ?? ''))
        );

        $txnStatus = strtolower(
            trim((string) ($response->data->status ?? ''))
        );

        $txnId = $response->data->TransactionID
            ?? $temptxnid;

        // =========================================
        // 11. API Failure
        // =========================================

        if (
            $apiStatus != 'success' ||
            in_array($txnStatus, ['failed', 'failure', 'error'])
        ) {

            $failureMessage = $response->data->mess
                ?? $response->data->message
                ?? $response->mess
                ?? $response->message
                ?? 'Payment Failed';

            DB::table('bbpstxn')->insert([

                'uid' => $uid,

                'txnid' => $txnId,

                'status' => $response->data->status
                    ?? 'FAILED',

                'amount' => $amount,

                'response' => json_encode($response),

                'canumber' => $data['param1'] ?? '',

                'boperator' => $getDetails->id,

                'date' => now(),

                'displayName' => substr(
                    $user->name ?? '',
                    0,
                    255
                )

            ]);

            $logError(
                'BBPS API PAYMENT FAILED',
                $failureMessage,
                [
                    'api_status' => $apiStatus,
                    'transaction_status' => $txnStatus,
                    'http_code' => $httpCode
                ]
            );

            return response()->json([
                'status' => 'ERROR',
                'message' => $failureMessage,
                'txnid' => $txnId
            ]);
        }

        // =========================================
        // 12. API Success: Save Transaction First
        // =========================================

        $bbpstxnId = DB::table('bbpstxn')->insertGetId([

            'uid' => $uid,

            'txnid' => $txnId,

            'status' => 'PROCESSING',

            'amount' => $amount,

            'response' => json_encode($response),

            'canumber' => $data['param1'] ?? '',

            'boperator' => $getDetails->id,

            'date' => now(),

            'displayName' => substr(
                $user->name ?? '',
                0,
                255
            )

        ]);

        // =========================================
        // 13. Get BBPS OPID
        // =========================================

        $opid = DB::table('bbps_categories')
            ->where('cat_key', $getDetails->category_key)
            ->value('id');

        if (!$opid) {

            $logError(
                'BBPS OPID ERROR',
                'BBPS category OPID not found',
                ['transaction_id' => $txnId]
            );

            DB::table('bbpstxn')
                ->where('id', $bbpstxnId)
                ->update([
                    'status' => 'PROCESSING_ERROR'
                ]);

            return response()->json([
                'status' => 'ERROR',
                'message' => 'Payment API successful, but BBPS OPID was not found. Please verify the transaction.',
                'txnid' => $txnId
            ]);
        }

        // =========================================
        // 14. Get Commission
        // =========================================

        $commissionData = DB::table('bbps')
            ->where('package', $user->package)
            ->where('opid', $opid)
            ->first();

        $commission = 0;

        if ($commissionData) {

            if ((int) $commissionData->percent === 1) {

                $commission = $amount *
                    ((float) $commissionData->amount / 100);

            } else {

                $commission = (float) $commissionData->amount;
            }
        }

        $commission = round((float) $commission, 2);

        // =========================================
        // 15. Wallet + Commission Transaction
        // =========================================

        DB::beginTransaction();

        $dbTransactionStarted = true;

        try {

            // Wallet debit
            $this->debitEntry(
                $uid,
                'BBPS',
                $txnId,
                $amount
            );

            // User commission
            if ($commission > 0) {

                $this->creditEntry(
                    $uid,
                    'BBPS COMMISSION',
                    $txnId,
                    $commission
                );
            }

            // Parent / Owner commission
            $this->distributeComm(
                $uid,
                'BBPS',
                'bbps',
                $amount,
                $txnId,
                $opid
            );

            // Final transaction status
            DB::table('bbpstxn')
                ->where('id', $bbpstxnId)
                ->update([
                    'status' => $response->data->status
                        ?? 'Success'
                ]);

            DB::commit();

            $dbTransactionStarted = false;

        } catch (\Throwable $e) {

            if ($dbTransactionStarted) {
                DB::rollBack();
                $dbTransactionStarted = false;
            }

            try {

                DB::table('bbpstxn')
                    ->where('id', $bbpstxnId)
                    ->update([
                        'status' => 'PROCESSING_ERROR'
                    ]);

            } catch (\Throwable $statusError) {

                $logError(
                    'BBPS STATUS UPDATE ERROR',
                    $statusError->getMessage(),
                    ['transaction_id' => $txnId]
                );
            }

            $logError(
                'BBPS WALLET/COMMISSION ERROR',
                $e->getMessage(),
                [
                    'transaction_id' => $txnId,
                    'line' => $e->getLine(),
                    'file' => $e->getFile()
                ]
            );

            return response()->json([
                'status' => 'ERROR',
                'message' => 'BBPS API payment successful, but wallet/commission processing failed. Please verify before retrying. Error: '
                    . $e->getMessage(),
                'txnid' => $txnId
            ]);
        }

        // =========================================
        // 16. Receipt Data
        // =========================================

        $receiptData = [

            'date' => now()->format('Y-m-d H:i:s'),

            'name' => $response->data->customername
                ?? $response->data->CustomerName
                ?? $user->name
                ?? 'NA',

            'paramdetails' => [],

            'txnid' => $txnId,

            'status' => $response->data->status
                ?? 'Success',

            'item1' => $getDetails->biller_name
                ?? 'BBPS BILL PAYMENT',

            'item2' => 'COMMISSION',

            'amount1' => $amount,

            'amount2' => $commission,

            'total' => $amount - $commission,

            'support' => DB::table('settings')
                ->where('name', 'cemail')
                ->value('value')

        ];

        // =========================================
        // 17. Success Response
        // =========================================

        return response()->json([

            'status' => 'SUCCESS',

            'message' => $response->data->mess
                ?? 'Bill Payment Successful',

            'view' => view(
                'receipt.bbps_new',
                $receiptData
            )->render(),

            'txnid' => $txnId,

            'operator_txnid' =>
                $response->data->OperatorTransactionId ?? ''

        ]);

    } catch (\Throwable $e) {

        if (
            $dbTransactionStarted &&
            DB::transactionLevel() > 0
        ) {
            DB::rollBack();
        }

        // Agar initial bbpstxn entry ho chuki hai to mark error.
        if ($bbpstxnId !== null) {

            try {

                DB::table('bbpstxn')
                    ->where('id', $bbpstxnId)
                    ->update([
                        'status' => 'PROCESSING_ERROR'
                    ]);

            } catch (\Throwable $statusError) {

                $logError(
                    'BBPS STATUS UPDATE ERROR',
                    $statusError->getMessage(),
                    ['transaction_id' => $txnId]
                );
            }
        }

        $logError(
            'BBPS MAIN ERROR',
            $e->getMessage(),
            [
                'transaction_id' => $txnId,
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]
        );

        return response()->json([
            'status' => 'ERROR',
            'message' => $e->getMessage(),
            'txnid' => $txnId
        ]);
    }
}

    public function subscription(Request $req, $type)
    {
        $category_key = $type == 'fastag' ? 'C10' : 'C15';
        $billers = DB::table('bbps_all_billers')->where('category_key', $category_key)->orderBy('biller_name', 'asc')->select('id', 'billerId', 'biller_name as biller', 'icon_url as icon')->where('is_available', 1)->get();
        return $req->req == 'api' ? response()->json(['status' => 'SUCCESS', 'message' => 'Billers Fetched successfully!!', 'type' => $type, 'data' => ['subscription_billers' => $billers]]) : view('bbps-new.subscription', ['billers' => $billers, 'catHead' => $type == 'fastag' ? 'FASTag' : 'Credit Card', 'type' => $type]);
    }
    public function get_details(Request $req, $type, $id)
    {
        $getDetails = DB::table('bbps_all_billers')->where('id', $id)->first();
        if ($getDetails->is_available != 1)
            return response()->json(['status' => 'ERROR', 'message' => 'Biller is inactive'], $req->req == 'api' ? 405 : 200);
        return $req->req == 'api' ? response()->json(['status' => 'SUCCESS', 'message' => 'Biller Details successfully!!', 'type' => $type, 'data' => ['biller_details' => $getDetails]]) : view('bbps-new.billerScreen', ['biller' => $getDetails, 'catHead' => $type == 'fastag' ? 'FASTag' : 'Credit Card']);
    }
    public function subscription_fetch_bill(Request $res)
    {
        try {
            $data = $res->all();
            if (!isset($data['billerId']))
                return response()->json(['status' => 'ERROR', 'message' => 'Send valid data'], $res->req == 'api' ? 400 : 200);
            $getDetails = DB::table('bbps_all_billers')->where('id', $data['billerId'])->first();
            $rules = [
                'param1' => [],
                'param2' => [],
                'param3' => [],
                'param4' => [],
            ];
            if ($getDetails->param1 != null) {
                if ($getDetails->param1_mandatory == 1) {
                    $rules['param1'][] = 'required';
                    $rules['param1'][] = 'regex:' . '/' . $getDetails->param1_regex . '/';
                }
            }
            if ($getDetails->param2 != null) {
                if ($getDetails->param2_mandatory == 1) {
                    $rules['param2'][] = 'required';
                    $rules['param2'][] = 'regex:' . '/' . $getDetails->param2_regex . '/';
                }
            }
            if ($getDetails->param3 != null) {
                if ($getDetails->param3_mandatory == 1) {
                    $rules['param3'][] = 'required';
                    $rules['param3'][] = 'regex:' . '/' . $getDetails->param3_regex . '/';
                }
            }
            if ($getDetails->param4 != null) {
                if ($getDetails->param4_mandatory == 1) {
                    $rules['param4'][] = 'required';
                    $rules['param4'][] = 'regex:' . '/' . $getDetails->param4_regex . '/';
                }
            }
            $messages = [
                'param1.required' => $getDetails->param1 . ' is required.',
                'param1.regex' => $getDetails->param1_regex . ' does not match the required pattern.',
                'param2.required' => $getDetails->param2 . ' is required.',
                'param2.regex' => $getDetails->param2_regex . ' does not match the required pattern.',
                'param3.required' => $getDetails->param3 . ' is required.',
                'param3.regex' => $getDetails->param3_regex . ' does not match the required pattern.',
                'param4.required' => $getDetails->param4 . ' is required.',
                'param4.regex' => $getDetails->param4_regex . ' does not match the required pattern.',
            ];
            // dd($rules);
            $validator = Validator::make($data, $rules, $messages);
            if ($validator->fails()) {
                $errors = $validator->errors();
                return response()->json(['status' => 'ERROR', 'info' => $errors, 'message' => $errors->first()], $res->req == 'api' ? 400 : 200);
            }
            $user = $res->user();
            // dd($user);
            $uid = $user->id;
            $check = $this->checkservice('bbps', $uid);
            if ($check->status == 'ERROR')
                return response()->json(['status' => 'INFO', 'message' => $check->message]);
            $api_key = DB::table('settings')->where('name', 'api_key')->first()->value;
            if ($getDetails->category_key == 'C10')
                $url = 'https://neelpe.co.in/api/service/v1/fast_tag/fetch_bill';
            else
                $url = 'https://neelpe.co.in/api/service/v1/credit_card/fetch_bill';
            $txnid = uniqid();
            $sendingData = array(
                "biller_id" => $getDetails->billerId,
                "param1" => $data['param1'] ?? null,
                "param2" => $data['param2'] ?? null,
                "param3" => $data['param3'] ?? null,
                "param4" => $data['param4'] ?? null,
                "txnid" => $txnid,
                'api_key' => DB::table('settings')->where('name', 'api_key')->first()->value
            );
            // return $sendingData;
            $response = $this->callApi($url, 'POST', json_encode($sendingData), 'p');
            // DB::table('test')->insert(['data' => json_encode(['url' => $url,'body' => $sendingData,'response' => $response])]);
            // return $response;
            // $response = '{"status":"SUCCESS","msg":"Transaction Successful","data":{"enquiryReferenceId":"TSB43565df31eff4274972064de33381045","CustomerName":" RAMESHA PARIDA","BillNumber":"NA","BillPeriod":"NA","BillDate":"18\/11\/2023","BillDueDate":"28\/11\/2023","BillAmount":"332.00","CustomerParamsDetails":[{"Name":"Consumer Id","Value":"202S03695536"}],"BillDetails":[],"AdditionalDetails":[]},"skey":"a6544d14b989bd131d2ef3f564e59d33"}';
            $response = json_decode($response);
            if ($response->status != 'SUCCESS') {
                return response()->json(['status' => 'INFO', 'message' => $response->msg], $res->req == 'api' ? 422 : 200);
            }
            $billData = $response->data;
            DB::table('bbps_session_data')->insert(['skey' => $response->skey, 'data' => json_encode($billData)]);
            $paramDetails = $billData->CustomerParamsDetails;
            $paramdetails = [];
            foreach ($paramDetails as $data) {
                $paramdetails[] = ['name' => $data->Name, 'value' => $data->Value];
            }
            $fetchdata = array(
                'reference' => $billData->enquiryReferenceId,
                'message' => $response->msg,
                'name' => $billData->CustomerName ?? 'NA',
                'billNumber' => $billData->BillNumber,
                'paramdetails' => $paramdetails,
                'item1' => 'Bill Date',
                'item1value' => $billData->BillDate,
                'item2' => 'Due Date',
                'item2value' => $billData->BillDueDate,
                'item3' => 'Amount',
                'item3value' => $billData->BillAmount,
                'support' => DB::table('settings')->where('name', 'cemail')->first()->value,
                'skey' => $response->skey,
            );
            return $res->req == 'api' ? response()->json(['status' => 'SUCCESS', 'message' => 'Bill details fetched successfully', 'data' => ['subscription_fetch_bill' => $fetchdata]]) :
                response()->json(['status' => 'SUCCESS', 'view' => view('receipt.bbps_bbps_fetch', $fetchdata)->render()]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()], $res->req == 'api' ? 500 : 200);
        }
    }


    public function subscription_pay_bill(Request $res)
    {
        return $this->pay_bill($res);
        //     try {
        //         $data = $res->all();
        //         if(!isset($data['billerId']))
        //         return response()->json(['status' => 'ERROR' , 'message' => 'Send valid data'],$res->req == 'api' ? 400 : 200);
        //         $getDetails = DB::table('bbps_all_billers')->where('id',$data['billerId'])->first();
        //         $rules = [
        //             'param1' => [],
        //             'param2' => [],
        //             'param3' => [],
        //             'param4' => [],
        //             'amount' => ['required','gt:0'],
        //             'skey' => [],
        //         ];
        //         if ($getDetails->param1 != null) {
        //             if($getDetails->param1_mandatory ==1)
        //             {
        //                 $rules['param1'][] = 'required';
        //                 $rules['param1'][] = 'regex:' . '/'.$getDetails->param1_regex.'/';
        //             }
        //         }
        //         if ($getDetails->param2 != null) {
        //             if($getDetails->param2_mandatory ==1)
        //             {
        //                 $rules['param2'][] = 'required';
        //                 $rules['param2'][] = 'regex:' . '/'.$getDetails->param2_regex.'/';
        //             }
        //         }
        //         if ($getDetails->param3 != null) {
        //             if($getDetails->param3_mandatory ==1)
        //             {
        //                 $rules['param3'][] = 'required';
        //                 $rules['param3'][] = 'regex:' . '/'.$getDetails->param3_regex.'/';
        //             }
        //         }
        //         if ($getDetails->param4 != null) {
        //             if($getDetails->param4_mandatory ==1)
        //             {
        //                 $rules['param4'][] = 'required';
        //                 $rules['param4'][] = 'regex:' . '/'.$getDetails->param4_regex.'/';
        //             }
        //         }
        //         $messages = [
        //             'param1.required' => $getDetails->param1.' is required.',
        //             'param1.regex' => $getDetails->param1_regex.' does not match the required pattern.',
        //             'param2.required' => $getDetails->param2.' is required.',
        //             'param2.regex' => $getDetails->param2_regex.' does not match the required pattern.',
        //             'param3.required' => $getDetails->param3.' is required.',
        //             'param3.regex' => $getDetails->param3_regex.' does not match the required pattern.',
        //             'param4.required' => $getDetails->param4.' is required.',
        //             'param4.regex' => $getDetails->param4_regex.' does not match the required pattern.',
        //         ];
        //         $validator = Validator::make($data, $rules,$messages);
        //         if ($validator->fails()) {
        //             $errors = $validator->errors();
        //             return response()->json(['status'=>'ERROR','info' => $errors,'message' => $errors->first()], $res->req == 'api' ? 400 : 200);
        //         }
        //         $amount = $res->amount;
        //         $user = $res->user();
        //         $uid = $user->id;
        //         $check = $this->checkservice('bbps',$uid);
        //         if($check->status == 'ERROR')
        //         return response()->json(['status'=>'ERROR','message'=>$check->message]);
        //         $wallet = $this->checkwallet($uid);
        //         if($wallet < $amount)
        //         return response()->json(['status'=>'ERROR','message'=>'Insufficient fund in your wallet please recharge your wallet!!'],$res->req == 'api' ? 402 : 200);
        //         // $opid = DB::table('bbps_categories')->where('cat_key',$getDetails->category_key)->pluck('id')[0];
        //         // $commission = DB::table('bbps')->where('package',$user->package)->where('opid',$opid)->first();
        //         $commissionAmount = 0;
        //         // if($commission != null || $commission != "")
        //         // {
        //         //     if($commission->percent == 1)
        //         //         $commissionAmount = $amount * ($commission->amount / 100);
        //         //     else
        //         //         $commissionAmount = $commission->amount;
        //         // }
        //         $temptxnid = 'BBPS'.rand(1000000000,9999999999);
        //         #api call
        //         $api_key = DB::table('settings')->where('name','api_key')->first()->value;
        //         if($getDetails->category_key == 'C10')
        //         $url = 'https://neelpe.co.in/api/service/v1/fast_tag/pay_bill';
        //         else
        //         $url = 'https://neelpe.co.in/api/service/v1/credit_card/pay_bill';
        //         $sendinDdata = array(
        //             "biller_id" => $getDetails->billerId,
        //             "param1" => $data['param1']??null,
        //             "param2" => $data['param2']??null,
        //             "param3" => $data['param3']??null,
        //             "param4" => $data['param4']??null,
        //             "txnid" => $temptxnid,
        //             "api_key" => $api_key,
        //             "skey" => $data['skey']??null,
        //             "amount" => $data['amount']
        //             );
        //         #Transaction entry
        //         $txnEntry = array(
        //             'uid' => $uid,
        //             'txnid' => $temptxnid,
        //             'status' => 'PENDING',
        //             'amount' => $amount,
        //             'response' => '',
        //             'canumber' => $data['param1']??null,
        //             'boperator' => $getDetails->id,
        //             'type' => $getDetails->category_key == 'C10' ? 'fastag' : 'credit',
        //             "req" => json_encode($sendinDdata),
        //             );
        //         $this->insertdata('bbpstxn',$txnEntry);
        //         #debit section
        //         $type = $getDetails->category_key == 'C10' ? 'FASTAG' : 'CC';
        //         $this->debitEntry($uid,$type,$temptxnid,$amount);
        //         $response = $this->callApi($url,'POST',json_encode($sendinDdata),'p');
        //         #failure response 
        //         /*$response = '{"status":"FAILED","msg":"Calculation configuration issue","txnid":"BBPS4287709606","data":{"uid":73,"bid":546,"txnid":"BBPS4287709606","amount":1,"commission":"1","status":"FAILED","date":"2023-12-04 08:06:41","id":1862,"response":"{\"statuscode\":\"ISE\",\"actcode\":null,\"status\":\"Calculation configuration issue\",\"data\":null,\"timestamp\":\"2023-12-04 13:36:42\",\"ipay_uuid\":\"h0069ac44283-8a14-4b80-89f4-6d38671ca735-ELcPfBN0pEuh\",\"orderid\":null,\"environment\":\"LIVE\",\"internalCode\":null}","msg":"Calculation configuration issue"}}';*/
        //         #success response
        //       /* $response = '{"status":"SUCCESS","msg":"Transaction Successful","txnid":"BBPS4592918907","data":{"uid":73,"bid":546,"txnid":"BBPS4592918907","amount":"332.00","commission":"1","status":"SUCCESS","date":"2023-12-04 10:09:07","id":1865,"response":"{\"statuscode\":\"TXN\",\"actcode\":null,\"status\":\"Transaction Successful\",\"data\":{\"externalRef\":\"BBPS4592918907\",\"poolReferenceId\":\"1231204153908FKJPU\",\"txnValue\":\"332.00\",\"txnReferenceId\":\"TJ01333803390895B72A\",\"pool\":{\"account\":\"8094947450\",\"openingBal\":\"1515.55\",\"mode\":\"DR\",\"amount\":\"330.70\",\"closingBal\":\"1184.85\"},\"billerDetails\":{\"name\":\"TP Central Odisha Distribution Ltd.\",\"account\":\"202S03695536\"},\"billDetails\":{\"CustomerName\":\" RAMESHA PARIDA\",\"BillNumber\":\"202311182312202S03695536\",\"BillPeriod\":\"1\",\"BillDate\":\"18\\\/11\\\/2023\",\"BillDueDate\":\"28\\\/11\\\/2023\",\"BillAmount\":\"332.00\",\"CustomerParamsDetails\":[{\"Name\":\"Consumer Id\",\"Value\":\"202S03695536\"}],\"AdditionalDetails\":null}},\"timestamp\":\"2023-12-04 15:39:10\",\"ipay_uuid\":\"h0689ac46e4c-0862-4388-8812-60a96dac1bcf-mlrQzxBnbvtH\",\"orderid\":\"1231204153908FKJPU\",\"environment\":\"LIVE\"}","msg":"Transaction Successful"}}';*/
        //         $response = json_decode($response);
        //         $paramdetails = [];
        //         if($getDetails->fetch_bill != 0)
        //         {
        //             $fetchData = DB::table('bbps_session_data')->where('skey',$data['skey']??null)->first();
        //             if($fetchData != null)
        //             {
        //                 $fetchData = json_decode($fetchData->data);
        //                 foreach ($fetchData->CustomerParamsDetails as $data) {
        //                     $paramdetails[] = ['name' => $data->Name, 'value' => $data->Value];
        //                 }
        //             }
        //         }
        //         if($response->status == 'SUCCESS')
        //         {
        //             # data to be updated 
        //             $updateData = array(
        //                 'status' => $response->status,
        //                 'response' => json_encode($response),
        //                 );
        //             DB::table('bbpstxn')->where('txnid', $temptxnid)->update($updateData);
        //             $this->creditEntry($uid,$type.'-COMMISSION',$temptxnid,$commissionAmount);
        //             // $this->distributeComm($uid,$type.'-COMMISSION','bbps',$amount,$temptxnid,$opid);
        //             $data = array(
        //                 'date' => Carbon::now()->format('Y-m-d H:i:s'),
        //                 'name' => $fetchData->CustomerName??'NA',
        //                 'paramdetails' => $paramdetails,
        //                 'txnid' => $response->txnid,
        //                 'status' => $response->status,
        //                 'message' => $response->msg,
        //                 'item1' => $type,
        //                 'item2' => $type.'-COMMISSION',
        //                 'amount1' => $amount,
        //                 'amount2' => $commissionAmount,
        //                 'total' => $amount - $commissionAmount,
        //                 'support' => DB::table('settings')->where('name','cemail')->first()->value,
        //             );
        //             return $res->req == 'api' ? response()->json(['status' => 'SUCCESS' ,'message' => 'Subscription Receipt data' ,'data' => ['subscription_pay_bill' => $data]]) :
        //         response()->json(['status'=>'SUCCESS','view'=>view('receipt.bbps_new',$data)->render(),'closing'=>$wallet+$commissionAmount - $amount],200);
        //         }
        //         else
        //         {
        //             $updateData = array(
        //                 'status' => $response->status,
        //                 'response' => json_encode($response),
        //                 );
        //             DB::table('bbpstxn')->where('txnid', $temptxnid)->update($updateData);
        //             $this->creditEntry($uid,$type.'-REFUND',$temptxnid,$amount);
        //             return response()->json(['status' => $response->status,'message' => $response->msg],$res->req == 'api' ? 422 : 200);
        //         }
        //     }
        //     catch (\Exception $e)
        //     {
        //         return response()->json(['status' => 'ERROR' , 'message' => $e->getMessage()],$res->req == 'api' ? 500 : 200);
        //     }
    }
}
