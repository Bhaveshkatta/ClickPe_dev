<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\RechargeNew;

class RechargeStatusCheck extends Command
{
    protected $signature = 'recharge:check';

    protected $description = 'Check Pending Recharge And BBPS Status';

    public function handle()
    {
        \Log::info("Status Cron Started : " . now());

        $this->checkRecharge();

        $this->checkBBPS();

        \Log::info("Status Cron Finished : " . now());

        $this->info('Pending Transactions Checked Successfully');
    }


    // ======================================
    // Recharge Status Check
    // ======================================

    private function checkRecharge()
    {
        \Log::info("Recharge Status Check Started");

        $pendingTxns = DB::table('rechargetxn')
            ->where('status', 'PENDING')
            ->get();


        \Log::info("Pending Recharge Count : " . $pendingTxns->count());


        foreach ($pendingTxns as $txn) {


            $url = "https://sonitechno.in/api/recharge.aspx?"
                . "Type=checkstatus"
                . "&APIID=" . urlencode(config('app.sonitechnoApiId'))
                . "&Token=" . urlencode(config('app.sonitechnoApiToken'))
                . "&ClientID=" . urlencode($txn->clientid)
                . "&Format=JSON";


            $response = file_get_contents($url);


            if (!$response) {
                continue;
            }


            $resp = json_decode($response, true);


            if (!$resp) {
                continue;
            }


            $status = strtolower($resp['Status'] ?? '');



            // SUCCESS

            if ($status == "success") {


                $newTxnId = !empty($resp['STID'])
                    ? $resp['STID']
                    : $txn->txnid;


                DB::table('rechargetxn')
                    ->where('id', $txn->id)
                    ->update([

                        'txnid' => $newTxnId,

                        'status' => 'Success',

                        'message' => $resp['Message'] ?? '',

                        'response' => json_encode($resp)

                    ]);


                DB::table('wallet')
                    ->where('txnid', $txn->txnid)
                    ->update([

                        'txnid' => $newTxnId

                    ]);



                app()->make(RechargeNew::class)
                    ->distributeComm(

                        $txn->uid,

                        'RECHARGE-COMMISSIONk',

                        'comissionv3',

                        $txn->amount,

                        $newTxnId,

                        $txn->operator

                    );


                continue;
            }



            // FAILED

            if ($status == "failed") {


                DB::table('rechargetxn')
                    ->where('id', $txn->id)
                    ->update([

                        'status' => 'REFUND',

                        'message' => $resp['Message'] ?? '',

                        'response' => json_encode($resp)

                    ]);



                $walletDebit = DB::table('wallet')
                    ->where('txnid', $txn->txnid)
                    ->where('type', 'RECHARGE')
                    ->where('txntype', 'DEBIT')
                    ->first();



                if ($walletDebit) {


                    app()->make(RechargeNew::class)
                        ->creditEntry(

                            $txn->uid,

                            'RECHARGE-REFUND',

                            $txn->txnid,

                            $txn->amount

                        );



                    $commission = DB::table('wallet')
                        ->where('txnid', $txn->txnid)
                        ->where('type', 'RECHARGE-COMMISSION')
                        ->where('txntype', 'CREDIT')
                        ->first();



                    if ($commission) {


                        app()->make(RechargeNew::class)
                            ->debitEntry(

                                $txn->uid,

                                'RECHARGE-COMMISSION-R',

                                $txn->txnid,

                                $commission->credit

                            );
                    }

                }


                continue;
            }

        }


        \Log::info("Recharge Status Check Finished");

    }




    // ======================================
    // BBPS Status Check
    // ======================================

    private function checkBBPS()
    {

        \Log::info("BBPS Status Check Started");


        $pendingTxns = DB::table('bbpstxn')
            ->where('status','PENDING')
            ->get();



        \Log::info("Pending BBPS Count : ".$pendingTxns->count());



        foreach($pendingTxns as $txn)
        {


            $url = "https://sonitechno.in/api/recharge.aspx?"
                . "Type=checkstatus"
                . "&APIID=" . urlencode(config('app.sonitechnoApiId'))
                . "&Token=" . urlencode(config('app.sonitechnoApiToken'))
                . "&ClientID=" . urlencode($txn->txnid)
                . "&Format=JSON";



            $response = file_get_contents($url);



            if(!$response)
            {
                continue;
            }



            $resp = json_decode($response,true);



            if(!$resp)
            {
                continue;
            }



            $status = strtolower($resp['Status'] ?? '');



            // ================= SUCCESS =================


            if($status == "success")
            {


                $newTxnId = !empty($resp['STID'])
                    ? $resp['STID']
                    : $txn->txnid;



                DB::table('bbpstxn')
                    ->where('id',$txn->id)
                    ->update([

                        'txnid'=>$newTxnId,

                        'status'=>'Success',

                        'response'=>json_encode($resp)

                    ]);



                DB::table('wallet')
                    ->where('txnid',$txn->txnid)
                    ->update([

                        'txnid'=>$newTxnId

                    ]);



                continue;

            }




            // ================= FAILED =================


            if($status == "failed")
            {


                DB::table('bbpstxn')
                    ->where('id',$txn->id)
                    ->update([

                        'status'=>'REFUND',

                        'response'=>json_encode($resp)

                    ]);



                $walletDebit = DB::table('wallet')
                    ->where('txnid',$txn->txnid)
                    ->where('type','BBPS')
                    ->where('txntype','DEBIT')
                    ->first();



                if($walletDebit)
                {


                    app()->make(RechargeNew::class)
                        ->creditEntry(

                            $txn->uid,

                            'BBPS-REFUND',

                            $txn->txnid,

                            $txn->amount

                        );


                }



                continue;

            }


        }



        \Log::info("BBPS Status Check Finished");

    }

}