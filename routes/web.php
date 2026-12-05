<?php
use App\Http\Controllers\Psa;
use App\Http\Controllers\Dmt;
use App\Http\Controllers\Dmtp;
use App\Http\Controllers\Cron;
use App\Http\Controllers\Test;
use App\Http\Controllers\Bbps;
use App\Http\Controllers\Admin;
use App\Http\Controllers\spayout;
use App\Http\Controllers\addhaarpayout;
use App\Http\Controllers\Payout;
use App\Http\Controllers\spayoutcallBack;
use App\Http\Controllers\Website;
use App\Http\Controllers\Recharge;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Service_Form;
use App\Http\Controllers\Transactions;
use App\Http\Controllers\Notifications;
use App\Http\Controllers\AepsController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\BbpsController;
use App\Http\Controllers\PaymentGateway;
use App\Http\Controllers\PayoutController;
use App\Http\Controllers\MoveToBankController;
use App\Http\Controllers\TestTwoController;
use App\Http\Controllers\QtransferController;
use App\Http\Controllers\spayoutController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\ServiceForms;
use App\Http\Controllers\Settings;
use App\Http\Controllers\callbackRecharge;
use App\Http\Controllers\receipt;
use App\Http\Controllers\walletppiController;
use App\Http\Controllers\adminppiwallet;
use App\Http\Controllers\RechargeNew;
use App\Http\Controllers\AepsControllerNew;


use App\Http\Controllers\advexpresstransferspayout;
use App\Http\Controllers\advspayoutController;
use App\Http\Controllers\creditcardController;
use App\Http\Controllers\ekaepsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
/*Website*/
//Route::get('/', [Website::class, 'index'])->name('website');


/*MainController*/
Route::get('/', [Website::class, 'index'])->name('website');

// Route::get('/', [MainController::class, 'userLogin'])->name('user.login');

Route::get('/contact', [Website::class, 'contact'])->name('contact');
Route::get('/about', [Website::class, 'about'])->name('about');
Route::get('/blog', [Website::class, 'blog'])->name('blog');
Route::get('/service', [Website::class, 'service'])->name('service');
Route::get('/terms', [Website::class, 'terms'])->name('terms');
Route::get('/privacy', [Website::class, 'privacy'])->name('privacy');
Route::get('/cancel', [Website::class, 'cancel'])->name('cancel');
Route::get('/mycodes', [Website::class, 'mycodes']);



// Route::get('/', function(){
//     return redirect()->route('user.login');
// })->name('website');


Route::get('/login', [MainController::class, 'userLogin'])->name('user.login');

Route::post('/login', [MainController::class, 'login']);
Route::post('/loginverify', [MainController::class, 'loginverify']);
Route::post('/otpverify', [MainController::class, 'otpverify']);

Route::get('/user-logout', [MainController::class, 'logout'])->name('logout');

Route::get('/new-user-register', [MainController::class, 'signup'])->name('newUserRegister');
Route::post('/user-register', [MainController::class, 'registerUser'])->name('registerUser');

Route::get('/reset/{type}/{token}', [ResetPasswordController::class, 'index'])->name('reset');
Route::get('/forgot-pass/{type}', [MainController::class, 'forgotpass']);
Route::post('/forgot-pass-mail', [MainController::class, 'forgotsend']);

Route::get('/pendingk', [MainController::class, 'kycPending'])->name('pendingk');

Route::middleware(['checkService'])->group(function () {
    Route::get('/dashboard', [MainController::class, 'index'])->name('home');
    Route::get('/logout', [MainController::class, 'logout']);
    Route::get('/kyc', [MainController::class, 'kyc']);
    Route::get('/profile', [MainController::class, 'profile']);
    Route::get('/addmember', [MainController::class, 'addmember']);
    Route::post('/add-member', [MainController::class, 'memberreg']);
    Route::post('/add-member-charges', [MainController::class, 'addmembercharges']);
    Route::get('/addfund', [MainController::class, 'addfund']);
    // Route::post('/add-member',[MainController::class,'memberreg']);
    Route::get('/fundstatus', [MainController::class, 'fundstatus']);
    Route::post('/numberToWords', [MainController::class, 'addmembercharges'])->name('numberToWords');

    Route::post('/addfund-submit', [MainController::class, 'addfundsubmit']);
    Route::get('/user-profile-settings', [MainController::class, 'userProfileSettings'])->name('userProfileSettings');
    Route::post('/user-update/{type}', [MainController::class, 'updateProfileSettings'])->name('updateProfileSettings');
    Route::get('/download-id-certificate/{type}/{username}', [MainController::class, 'userIDCertificateDownload'])->name('userIDCertificateDownload');
    //payout 
    Route::get('/payout', [PayoutController::class, 'index'])->name('payoutIndex');
    // Route::POST('/payout-add-account',[PayoutController::class,'addaccount']);
    Route::POST('/payout-delete-account', [PayoutController::class, 'delaccount']);
    Route::POST('/initiate-payout', [PayoutController::class, 'initiate']);
    Route::post('/payout-transaction', [PayoutController::class, 'transaction']);

    //MoveToBank 
    Route::get('/move-to-bank', [MoveToBankController::class, 'index'])->name('payoutIndex');
    Route::post('/save-account-fund-request', [MoveToBankController::class, 'saveAccountFundRequest'])->name('save-account-fund-request');
    Route::POST('/payout-add-account', [MoveToBankController::class, 'addaccount']);
    Route::POST('/payout-delete-account', [MoveToBankController::class, 'delaccount']);

    Route::POST('/moveinitiate-payout', [MoveToBankController::class, 'movetobank']);

    Route::post('/payout-transaction', [MoveToBankController::class, 'transaction']);
    Route::post('/Mtb-account-Verify', [MoveToBankController::class, 'MtbaccountVerify'])->name('MtbaccountVerify');




    //  e commerce start

    Route::get('/productlist', [MainController::class, 'productlist']);

    Route::get('/product/buy/{id}', [MainController::class, 'buyproduct'])->name('product.buy');

    Route::post('/orderstore', [MainController::class, 'ordersubmit'])->name('order.store');

    Route::controller(Service_Form::class)->prefix('service-form')->group(function () {
        Route::get('/{service_id?}', 'index')->name('service_form.index');
    });

    # SWA Aeps 

    Route::get('/ekaeps', [ekaepsController::class, 'index'])->name('ekaeps');
    ;
    Route::post('/eko-aeps-onboard', [ekaepsController::class, 'onboardAeps'])->name('ekoaeps.onboard');

    Route::get('/activateaeps', [ekaepsController::class, 'activateaeps'])->name('activateaeps');
    ;

    Route::post('/eko-activate-aeps', [ekaepsController::class, 'EkoActivateAeps'])->name('ekoaeps.ActivateAeps');
    Route::get('/aepsekyc', [ekaepsController::class, 'Ekoaepsekyc'])->name('ekoaeps.aepsekyc');
    Route::get('/Biometricverify', [ekaepsController::class, 'Biometricverify'])->name('ekoaeps.Biometricverify');

    Route::post('/eko-aeps-otpverify', [ekaepsController::class, 'Aepsotpverify'])->name('ekoaepsotpverify.onboard');



    #SWA Aeps





    //AEPS NEW-Controller

    Route::get('/get-local-ip', [AepsControllerNew::class, 'getLocalIP']);
    Route::get('/aeps-new', [AepsControllerNew::class, 'index']);
    Route::post('/aeps-onboard', [AepsControllerNew::class, 'onboardAeps'])->name('aeps.onboard');
    Route::post('/aeps-OnboardStauts', [AepsControllerNew::class, 'OnboardStauts'])->name('aeps.OnboardStauts');
    Route::get('/aeps-Activate', [AepsControllerNew::class, 'oNactivate']);
    Route::post('/aeps-onboardActivation', [AepsControllerNew::class, 'onboardActivation'])->name('aeps.activate');

    Route::post('/aepstfareg', [AepsControllerNew::class, 'aepstfareg']);
    Route::post('/aepstfaAuth', [AepsControllerNew::class, 'aepstfaAuth']);
    Route::post('/aeps-balance-enquiry', [AepsControllerNew::class, 'balanceenq']);
    Route::post('/aeps-mini-statement', [AepsControllerNew::class, 'miniStatement']);
    Route::post('/aeps-cash-withdrawal', [AepsControllerNew::class, 'cashWithdrawal']);
    Route::post('/aeps-cash-aadharpay', [AepsControllerNew::class, 'aadharPay']);
    Route::post('/aeps-location-update', [AepsControllerNew::class, 'Aepslocation']);



    #dmt activity
    Route::get('/money-transfer', [Dmt::class, 'index'])->name('dmt');
    Route::get('/dmt-kyc', [Dmt::class, 'dmt_kyc'])->name('dmtKyc');

    Route::post('/dmt-login', [Dmt::class, 'login'])->name('dmtLogin');
    Route::post('/dmt-register/send-data', [Dmt::class, 'register'])->name('dmtRegister');

    Route::middleware(['dmt'])->group(function () {
        Route::get('/dmt-call-account-data', [Dmt::class, 'dmtData'])->name('dmtAccountData');
        Route::any('dmt-logout', [Dmt::class, 'dmtLogout'])->name('dmtLogout');
        Route::post('/dmt-addaccount', [Dmt::class, 'addaccount'])->name('dmtAddAccount');
        Route::get('dmt-delete-account/{account}', [Dmt::class, 'deleteAccount'])->name('dmtDeleteAccount');
        Route::post('/initiate-dmt-transaction', [Dmt::class, 'initiateTransaction'])->name('dmtInitiateTransaction');
        Route::post('/do-dmt-transactions', [Dmt::class, 'doTransaction'])->name('doTransaction');
        Route::post('/dmt-account-verify', [Dmt::class, 'dmtAccountVerify'])->name('dmtAccountVerify');
    });


    #dmt activity
    Route::get('/p-money-transfer', [Dmtp::class, 'index'])->name('dmtp');
    Route::post('/dmtremmiter', [Dmtp::class, 'dmtremmitercheck'])->name('dmt.dmtremmitercheck');
    Route::get('/remit_Details', [Dmtp::class, 'remitDetails'])->name('remitDetails');
    Route::get('/newkyc', [Dmtp::class, 'newkyc'])->name('newkycdmtp');
    Route::post('newkyc', [Dmtp::class, 'dmtkycsb'])->name('user.dmt.dmtkycsb');

    Route::post('/charges', [Dmtp::class, 'charges'])->name('charges');


    Route::post('fetch_bene', [Dmtp::class, 'fetch_bene'])->name('dmt.fetch_bene');
    Route::any('addbene', [Dmtp::class, 'addbene'])->name('dmt.addbene');
    Route::post('dltbene', [Dmtp::class, 'dltbene'])->name('dmt.dltbene');


    Route::get('/remitterekyc', [Dmtp::class, 'remitterekyc'])->name('remitterekyc');
    Route::post('dmtkyc', [Dmtp::class, 'dmtkyc'])->name('dmt.dmtkyc');

    Route::post('txn', [Dmtp::class, 'test_dotxn'])->name('dmt.txn');
    Route::post('txn_verify', [Dmtp::class, 'dotxn'])->name('user.dmt.txn_verify');


    Route::post('/dmt-register/send-data', [Dmtp::class, 'register'])->name('dmtRegister');
    Route::middleware(['dmt'])->group(function () {
        Route::get('/dmt-call-account-data', [Dmtp::class, 'dmtData'])->name('dmtAccountData');
        Route::any('dmt-logout', [Dmtp::class, 'dmtLogout'])->name('dmtLogout');
        Route::post('/dmt-addaccount', [Dmtp::class, 'addaccount'])->name('dmtAddAccount');
        Route::get('dmt-delete-account/{account}', [Dmtp::class, 'deleteAccount'])->name('dmtDeleteAccount');
        Route::post('/initiate-dmt-transaction', [Dmtp::class, 'initiateTransaction'])->name('dmtInitiateTransaction');
        Route::post('/do-dmt-transactions', [Dmtp::class, 'doTransaction'])->name('doTransaction');
        Route::post('/dmt-account-verify', [Dmtp::class, 'dmtAccountVerify'])->name('dmtAccountVerify');
    });

    #qtransfer activity
    Route::get('/quick-transfer', [QtransferController::class, 'index']);
    Route::get('/fetch-data-by-number', [QtransferController::class, 'fetch']);
    Route::post('/qtransfer-initiate', [QtransferController::class, 'initiate']);
    Route::post('qtransfer-transaction', [QtransferController::class, 'transaction']);


    #safexpay payout
    Route::get('/fetch-data-by-number', [spayoutController::class, 'fetch']);
    Route::post('/qtransfer-initiate', [spayoutController::class, 'initiate']);
    Route::post('qtransfer-transaction', [spayoutController::class, 'transaction']);
    Route::delete('payaccountdel/{account}', [spayoutController::class, 'deleteAccount'])->name('spayDeleteAccount');


    Route::get('/payout-mobile', [spayout::class, 'index']);
    Route::post('/oottp-mobile', [spayout::class, 'sotp'])->name('oottp');
    Route::any('/accdash-mobile', [spayout::class, 'accdash'])->name('accdash');
    Route::post('/payout-login', [spayout::class, 'login']);
    Route::get('/spayout/details', [spayout::class, 'details'])->name('accdetails');
    Route::post('/spayout-mob', [spayoutController::class, 'addaccountindex'])->name('addSpayout');
    //Route::post('/addAccount',[spayoutController::class,'addAccountpayout'])->name('addAccount');
    Route::post('/spayout/payOut', [spayoutController::class, 'payOutTxn'])->name('payOutTxn');
    Route::post('/spayout/payTxn', [spayoutController::class, 'Payoutwithoutbene'])->name('payTxn');
    Route::post('/spayout/ptxn', [spayoutController::class, 'Payoutwithoutbene2'])->name('ptxn');
    Route::get('/txnspayout', [reportController::class, 'report'])->name('report');
    Route::post('/scallback', [spayoutcallBack::class, 'payoutCallback']);



    #Adv Express Transfer

    Route::get('/adv-express-transfer', [advexpresstransferspayout::class, 'index']);

    Route::get('/creditcardbillpay', [creditcardController::class, 'index'])->name('creditcardbillpay');
    ;
    Route::post('/billpaycreditcard', [creditcardController::class, 'payBill'])->name('billpaycreditcard');




    Route::post('/adv-express-payout-login', [advexpresstransferspayout::class, 'login']);
    Route::post('/adv-oottp-mobile', [advexpresstransferspayout::class, 'sotp'])->name('advoottp');
    Route::any('/adv-accdash-mobile', [advexpresstransferspayout::class, 'accdash'])->name('advaccdash');




    Route::post('/advspayout-mob', [advspayoutController::class, 'addaccountindex'])->name('advaddSpayout');
    Route::post('/advspayout/payOut', [advspayoutController::class, 'payOutTxn'])->name('advpayOutTxn');
    Route::post('/advspayout/payTxn', [advspayoutController::class, 'Payoutwithoutbene'])->name('advpayTxn');


    Route::post('/advspayout/ptxn', [advspayoutController::class, 'Payoutfundtransfer'])->name('advptxn');



    Route::get('/advtxnspayout', [advreportController::class, 'report'])->name('advreport');
    Route::post('/advscallback', [advspayoutcallBack::class, 'advpayoutCallback']);


    Route::get('/adv-fetch-data-by-number', [advspayoutController::class, 'advfetch']);
    Route::post('/advqtransfer-initiate', [advspayoutController::class, 'advinitiate']);
    Route::post('advqtransfer-transaction', [advspayoutController::class, 'advtransaction']);
    Route::delete('advpayaccountdel/{account}', [advspayoutController::class, 'deleteAccount'])->name('advspayDeleteAccount');

    Route::post('/adv-account-Verify', [MoveToBankController::class, 'advaccountVerify'])->name('advaccountVerify');
    Route::post('/advaccountVerifyexpress', [MoveToBankController::class, 'advaccountVerifyexpress'])->name('advaccountVerifyexpress');


    #Adv Express Transfer


    #aadhaar verify
    Route::get('/xpayout-mobile', [addhaarpayout::class, 'index'])->name('kycwallet');
    Route::get('/sent-otp', [addhaarpayout::class, 'kycxpressotp'])->name('kycxpress');
    Route::post('/v-otp', [addhaarpayout::class, 'kycxpressverify'])->name('kycxpressverify');


    Route::post('/A-otp', [addhaarpayout::class, 'aadhaarOOTP'])->name('aadhaarOOTP');
    Route::post('/Av-otp', [addhaarpayout::class, 'aadhaarVerifyOtp'])->name('aadhaarVerifyOtp');
    Route::get('/aadhaarCheck', [addhaarpayout::class, 'aadhaarcheck'])->name('aadhaarcheck');
    Route::get('/xpayoutpay/{m}', [addhaarpayout::class, 'xaddaccount'])->name('xaddSpayout');
    Route::post('/xpayoutpay', [addhaarpayout::class, 'addAccount'])->name('xaddAccount');
    Route::post('/getaccount', [addhaarpayout::class, 'getaccount'])->name('getaccount');
    Route::post('/Pay', [addhaarpayout::class, 'Payoutwithoutbene2'])->name('paykyctxn');
    // Route::post('/Pay',[addhaarpayout::class,'Payoutwithoutbene2'])->name('paykyctxn');
    Route::post('/movetobankyc', [addhaarpayout::class, 'movetobankyc'])->name('movetobankyc');
    Route::post('/kyc-account-Verify', [addhaarpayout::class, 'kycaccountVerify'])->name('kycaccountVerify');




    //payment PG runpaisa
// Route::get('/pg', [PaymentGateway::class, 'pgR'])->name('pgR');
    Route::get('/wRefill', [PaymentGateway::class, 'pgIndex'])->name('pgIndex');
    Route::post('/wRefill', [PaymentGateway::class, 'pgordercreate'])->name('pgorder');


    #newpg

    Route::get('/get-pg-charges', [PaymentGateway::class, 'getPgCharges'])->name('getPgCharges');
    Route::get('/get-new-pg-charges', [PaymentGateway::class, 'getnewPgByCard'])->name('getnewPgByCard');



    // Route::get('/newRefill', [PaymentGateway::class, 'newpgIndex'])->name('newRefill');
    Route::get('/newRefill', [PaymentGateway::class, 'newpgIndex'])->name('newRefill');


    Route::post('/newRefill', [PaymentGateway::class, 'pgonewrdercreate'])->name('newpgorder');
    Route::get('/get-new-pg-partners', [PaymentGateway::class, 'getnewPgPartners'])->name('getnewPgPartners');
    Route::get('/getPgCards', [PaymentGateway::class, 'getPgCards'])->name('getPgCards');
    #ppi
    Route::get('/ppiwallet', [walletppiController::class, 'ppiwallet'])->name('ppiwallet');
    Route::post('/ppiwallet', [walletppiController::class, 'agentadd'])->name('ppiwallet');
    Route::post('/generateUrl', [walletppiController::class, 'generateUrl'])->name('generateUrl');
    Route::get('/ppicallback', [walletppiController::class, 'ppicallback']);
    Route::get('/ppirefund', [walletppiController::class, 'ppirefund'])->name('user.ppiwallet');
    Route::post('/refund-process', [walletppiController::class, 'ppiWrefund']);
    #Bbps activity
    Route::get('/bbps-index', [Bbps::class, 'index']);
    Route::get('/get-operators-by-cat', [Bbps::class, 'opbyCat']);
    Route::get('get-biller-params', [Bbps::class, 'getParams']);
    Route::post('/bbps-fetch-bill', [Bbps::class, 'fetchBill']);
    Route::post('/bbps-pay-bill', [Bbps::class, 'payBill']);






    #mail activity
    Route::get('/testmail', [MainController::class, 'sendEmail']);

    #Recharge
// Route::get('/recharge-mobile',[Recharge::class,'mobile']);
// Route::any('/recharge-fetch-operator',[Recharge::class,'fetchoperator']);
// Route::post('/do-recharge',[Recharge::class,'doRecharge']);


    #RechargeNew
    Route::get('/mobile-recharge', [RechargeNew::class, 'index']);
    Route::get('/get-plans', [RechargeNew::class, 'fetchoperator']);
    Route::post('/do-recharge-submit', [RechargeNew::class, 'doSubmitRecharge'])->name('do.recharge');
    Route::get('/mobileinfo', [RechargeNew::class, 'mobileinfo']);


    #PSA
    Route::get('/psa', [Psa::class, 'index']);
    Route::POST('/submit-psa', [Psa::class, 'submitPsa']);
    Route::POST('/buy-uti', [Psa::class, 'buy']);

    #basic 
    Route::get('/commission-charges', [MainController::class, 'commCharge'])->name('commCharge');
    Route::get('/user-fetch-package-commission/{item}/{package}', [MainController::class, 'fetchCommCharge'])->name('fetchCommCharge');
    Route::get('/user-raise-ticket', [MainController::class, 'raiseTicket'])->name('raiseTicket');
    Route::post('/user-submit-ticket', [MainController::class, 'submitComplain'])->name('submitComplain');

    #transactions
    Route::get('/transactions/{type}', [Transactions::class, 'index']);
    Route::get('/transactions/reports', [Transactions::class, 'reportindex']);
    Route::get('/fetch-transaction/{type}', [Transactions::class, 'fetch']);
    Route::get('/download-pdf', [receipt::class, 'downloadPdf']);
    Route::get('/adv-download-pdf', [receipt::class, 'advdownloadPdf']);


    Route::get('/advtransaction/print/{id}', [Transactions::class, 'advprintTransaction'])->name('advtransaction.print');
    Route::get('/creditcard/print/{id}', [Transactions::class, 'creditcardprintTransaction'])->name('creditcardtransaction.print');






    Route::get('/transaction/print/{id}', [Transactions::class, 'printTransaction'])->name('transaction.print');



    Route::get('/print-receipt/{txnid}', [receipt::class, 'printReceipt'])->name('printReceipt');


    Route::get('/dmtdownload-pdf', [receipt::class, 'dmtdownloadPdf']);
    Route::get('/aepsdownload-pdf', [receipt::class, 'aepsdownloadPdf']);

    //Route::get('/resume', [PdfGeneratorController::class, 'index']);

    #creadit fund

    Route::get('/creditfund/{type}', [MainController::class, 'creditfund'])->name('creditfund');
    Route::post('/walletsubmit/{type}', [MainController::class, 'walletsubmit'])->name('walletsubmit');


    # Transfer AEPS to Main Wallet

    Route::post('/aeps', [MainController::class, 'aepsTransfer'])->name('aepsTransfer');
    Route::get('/rethome', [MainController::class, 'rethome']);

    #wallet to wallet
    Route::get('/wallet-to-wallet', [MainController::class, 'walletTowallet'])->name('walletTowallet');
    Route::get('/fetch-user-by-mobile/{mobile}', [MainController::class, 'fetchUser'])->name('fetchUser');
    Route::post('/wallet-to-wallet-credit', [MainController::class, 'walletToWalletCredit'])->name('walletToWalletCredit');

    #payment gateway
    Route::get('/add-fund-by-pg', [PaymentGateway::class, 'index'])->name('addfundByPg');
    Route::post('/add-fund-by-pg-initiate', [PaymentGateway::class, 'initiateTransaction'])->name('addFundByPg');
    Route::get('/get-pg-partners', [PaymentGateway::class, 'getPgPartners'])->name('getPgPartners');
    #Account verify
    Route::post('/account-verify', [MainController::class, 'accountVerify'])->name('accountVerify');


    Route::get('/other-services', [MainController::class, 'otherServices'])->name('otherServices');


    #new bbps 
    Route::controller(BbpsController::class)->prefix('bbps')->group(function () {
        Route::get('/', 'index')->name('bbps.index');
        Route::get('/fetch/{cat_key}', 'fetch_by_cat')->name('bbps.fetch_by_cat');
        Route::get('/fetch-params/{billerId}', 'get_params')->name('bbps.fetch_biller.params');
        Route::post('/fetch_bill', 'fetch_bill')->name('bbps.fetch_bill');
        Route::post('/pay_bill', 'pay_bill')->name('bbps_new.paybill');
    });

    Route::controller(BbpsController::class)->prefix('subscription')->group(function () {
        Route::get('/{type}', 'subscription')->name('subscription.index');
        Route::get('/{type}/{id}/{name}', 'get_details')->name('subscription.get_details');
        Route::post('/fetch_bill', 'fetch_bill')->name('subscription.fetch_bill');
        Route::post('/pay_bill', 'subscription_pay_bill')->name('subscription.paybill');
    });

    Route::prefix('other-service')->controller(MainController::class)->group(function () {
        Route::get('pan_verification', function () {
            return view('otherServices.panVerification');
        })->name('user.pan_verification');
        Route::post('pan_verification', 'pan_verification_details')->name('verifyPan');
    });

    Route::post('web-file-uploads', [Settings::class, 'Web_File_Uploads'])->name('web.file_uploads');

    Route::controller(ServiceForms::class)->prefix('service-form')->group(function () {
        Route::get('create/{id}', 'create')->name('service_form.create');
        Route::post('store', 'store')->name('service_form.store');
        Route::get('index/{id}', 'index')->name('service_form.index');
        Route::post('ajax-service-form', 'Ajax_Service_Form')->name('service_form.ajax_service_form');
    });

});
Route::post('/submit-kyc', [MainController::class, 'submitkyc']);

Route::get('/kyc-form', [MainController::class, 'kyc_form'])->name('kyc-form');

Route::prefix('aadhar_verification')->controller(MainController::class)->group(function () {
    Route::post('send_otp', 'aadhar_send_otp')->name("aadhar_verification_send_otp");
    Route::post('validate_otp', 'aadhar_validate_otp')->name("aadhar_verification_validate_otp");
});

#testingByAachuki
Route::get('/test', [Test::class, 'index'])->name('test');




#admin section
Route::get('/superadmin', [Admin::class, 'index'])->name('admin');
Route::post('/admin-login', [Admin::class, 'login'])->name('adminLogin');
Route::post('/admin-login-verify', [Admin::class, 'loginVverify'])->name('loginVverify');
Route::post(
    '/admin/upload-profile',
    [Admin::class, 'uploadProfile']
)
    ->name('admin.upload.profile');
Route::middleware(['admin'])->group(function () {

    # ecommerce -----------------------------------------------------------------------------
    Route::get('/add-product', [Admin::class, 'addProduct'])->name('admin.product.addProduct');
    Route::post('/submitproduct', [Admin::class, 'submitProduct'])->name('submitProduct');
    Route::get('/product-list', [Admin::class, 'productlist'])->name('admin.product.productlist');
    Route::any('/product-update/{type}/{id}', [Admin::class, 'productupdate'])->name('productupdate');
    Route::get('/orderlist', [Admin::class, 'orderlist'])->name('product.orderlist');

    //------------------aadhaar kyc-----------------------------------------------//

    //------------------pg list-----------------------------------------------//

    Route::get('/Pg-Switching', [Admin::class, 'PgSwitching'])->name('admin.Pg-Switching');
    Route::post('/update-pg', [Admin::class, 'updatePg'])->name('update-pg');

    Route::get('/new-create', [Admin::class, 'NewCreatePg'])->name('admin.new-create');
    Route::post('/new-save-pg', [Admin::class, 'newsavepg'])->name('admin.new-save-pg');

    Route::get('/pglist', [Admin::class, 'pglist'])->name('admin.pglist');
    Route::post('/update-status/{id}', [Admin::class, 'pglistupdateStatus'])->name('update.status');
    Route::get('/get-pg-charges/{pg_id}', [Admin::class, 'getPgCharges']);
    Route::post('/update-pg-charges', [Admin::class, 'updatePgCharges']);






    Route::get('/userkycdetails', [Admin::class, 'userkycdetails'])->name('userkycdetails');
    Route::get('/kycuserlist', [Admin::class, 'pricekyc'])->name('pricekyc');
    Route::post('/kycprice', [Admin::class, 'kycprice'])->name('kycprice');
    Route::get('/kyc-pdf', [receipt::class, 'kycpdf']);

    //--------------------------------Admin----------------------------------------//   
    Route::get('/fetch-list-member/{type}', [Admin::class, 'listMember'])->name('listMember');
    Route::get('/admin-member-login/{memberId}', [Admin::class, 'userLogin'])->name('userLogin');
    Route::get('/admin-member-service/{memberId}', [Admin::class, 'userService'])->name('userService');
    Route::get('/admin-member-view/{memberId}', [Admin::class, 'userView'])->name('userView');
    Route::post('/hold-wallet', [Admin::class, 'holdWallet'])->name('hold.wallet');

    Route::get('/admin-logout', [Admin::class, 'adminLogout'])->name('adminLogout');
    Route::get('/admin-add-user', [Admin::class, 'adminAdduser'])->name('adminAdduser');
    Route::post('/add-user', [Admin::class, 'addUser'])->name('addUser');
    Route::get('/user-request', [Admin::class, 'userRequest'])->name('userRequest');
    Route::post('/approve-user-request', [Admin::class, 'approveUser'])->name('approveUser');
    Route::get('/reject-user/{id}', [Admin::class, 'rejectUser'])->name('rejectUser');
    Route::get('/login-logs/{type}', [Admin::class, 'loginLogs'])->name('loginLogs');
    Route::get('/user-tickets/{type}', [Admin::class, 'userTickets'])->name('userTickets');
    Route::post('/close-user-ticket', [Admin::class, 'closeTicket'])->name('closeTicket');
    Route::get('/user-pending-kyc/{type}', [Admin::class, 'pendingKyc'])->name('pendingKyc');
    Route::get('/approve-kyc/{id}', [Admin::class, 'approveKyc'])->name('approveKyc');
    Route::get('/reject-kyc/{id}', [Admin::class, 'rejectKyc'])->name('rejectKyc');
    Route::get('/profile-kyc-delete/{id}', [Admin::class, 'rejectKyc'])->name('rejectKyc');
    Route::get('/users-aeps-kyc', [Admin::class, 'aepsKyc'])->name('aepsKyc');

    Route::get('/aeps-kyc-delete/{id}', [Admin::class, 'aepsKycdelete'])->name('aepsKycdelete');
    Route::get('/payout-account-request/{type}', [Admin::class, 'accountApproval'])->name('accountApproval');

    Route::get('/xpressaccount', [Admin::class, 'xpressaccount'])->name('xpressaccount');
    Route::post('/xpresslimit', [Admin::class, 'xpresslimit'])->name('xpresslimit');


    // my ccode 

    Route::get('/advxpressaccount', [Admin::class, 'advxpressaccount'])->name('advxpressaccount');
    Route::post('/advxpresslimit', [Admin::class, 'advxpresslimit'])->name('advxpresslimit');




    // my ccode 







    Route::get('/approve-account/{id}', [Admin::class, 'approveAccount'])->name('approveAccount');
    Route::get('/reject-payout-account/{id}', [Admin::class, 'rejectAccount'])->name('rejectAccount');
    Route::get('/payout-account-delete/{id}', [Admin::class, 'rejectAccount'])->name('deleteAccount');
    Route::get('/wallet-ledger', [Admin::class, 'walletHistory'])->name('walletHistory');
    Route::get('/user-fund/{type}', [Admin::class, 'userWallet'])->name('userWallet');
    Route::post('/wallet-fund/{type}', [Admin::class, 'walletActivity'])->name('walletActivity');
    Route::get('/topup-requests/{type}', [Admin::class, 'walletTopup'])->name('walletTopup');
    Route::get('/topup-request-action/{type}/{id}', [Admin::class, 'topupAction'])->name('topupAction');
    Route::get('/manage-package', [Admin::class, 'managePackage'])->name('managePackage');
    Route::any('/admin-package-action/{type}/{id}', [Admin::class, 'packageAction'])->name('packageAction');
    Route::post('/admin-create-package', [Admin::class, 'createPackage'])->name('createPackage');


    Route::get('/admin-package-commission', [Admin::class, 'packageCommission'])->name('packageCommission');

    Route::get('/aeps-commission', [Admin::class, 'aepscommission'])->name('aepscommission');
    #Website settings:
    Route::get('/website_settings', [Admin::class, 'website_settings'])->name('website_settings');
    Route::post('/admin/banner/store', [Admin::class, 'save_web_settings'])->name('admin.banner.store');
    Route::get('/admin/banner/delete/{id}', [Admin::class, 'delete_web_setting'])->name('admin.banner.delete');
    Route::post('/admin/banner/status', [Admin::class, 'toggle_banner_status'])->name('admin.banner.status');








    Route::get('/admin-fetch-package-commission/{item}/{package}', [Admin::class, 'fetchCommCharge'])->name('fetchCommCharge');
    Route::post('/admin-save-comm-charges', [Admin::class, 'saveCommCharge'])->name('saveCommCharge');
    Route::get('/manage-settings', [Admin::class, 'manageSettings'])->name('manageSettings');
    Route::post('/submit-manage-setting', [Admin::class, 'submitSetting'])->name('submitSetting');
    Route::get('/admin-add-company-account', [Admin::class, 'addCompanyAccount'])->name('addCompanyAccount');
    Route::post('/add-bank-account', [Admin::class, 'addBankAccount'])->name('addBankAccount');
    Route::post('/bankcharge', [Admin::class, 'bankcharge'])->name('bankcharge');

    Route::get('/admin-manage-services', [Admin::class, 'manageService'])->name('manageService');
    Route::post('/admin-save-changes-services', [Admin::class, 'saveServiceChanges'])->name('saveServiceChanges');
    Route::any('/admin-manage-bank-account/{type}/{id}', [Admin::class, 'adminDeleteBank'])->name('adminDeleteBank');

    Route::any('/bankcharge-delete/{id}', [Admin::class, 'bankchargedelete'])->name('bankchargedelete');

    Route::get('/admin-other-services/{type}', [Admin::class, 'adminOtherServices'])->name('adminOtherServices');
    Route::post('/admin-add-other-service', [Admin::class, 'adminAddOtherservice'])->name('adminAddOtherservice');
    Route::get('/admin-delete-other-service/{id}', [Admin::class, 'adminDeleteOtherservice'])->name('adminDeleteOtherservice');
    Route::get('/admin-profile-settings', [Admin::class, 'profileSettings'])->name('profileSettings');
    Route::get('/admin/recharge-report', [Admin::class, 'rechargeReport'])->name('admin.recharge.report');
    Route::get('/bbps-report', [Admin::class,'bbpsReport'])->name('admin.bbps.report');
    Route::post('/admin-reset-password', [Admin::class, 'resetPassword'])->name('resetPassword');
    Route::post('/admin-update-users-services', [Admin::class, 'updateUserService'])->name('updateUserService');
    Route::get('/admin-member-edit/{id}', [Admin::class, 'adminUserEdit'])->name('adminUserEdit');
    Route::get('/admin-Userplimit-edit/{id}', [Admin::class, 'adminUserplimit'])->name('adminUserplimit');

    //-----pG----//
    Route::get('/admin-pgcharge/{id}', [Admin::class, 'adminPGcharge'])->name('adminPG');
    Route::post('/save-pg-charges', [Admin::class, 'savePgCharges'])->name('save-pg-charges');
    Route::post('/pgRateSave', [Admin::class, 'pgRateSave'])->name('pgRateSave');

    #newpglist
    Route::get('/newpglist', [Admin::class, 'newpglist'])->name('admin.newpglist');
    Route::post('/new-update-status/{id}', [Admin::class, 'pgNewupdateStatus']);
    Route::get('/new-pgcharge/{id}', [Admin::class, 'NewPGcharge'])->name('adminPG');
    Route::post('/newpgRateSave', [Admin::class, 'newpgRateSave'])->name('newpgRateSave');
    Route::get('/fetch-pg-charges', [Admin::class, 'fetchnewPgCharges'])->name('fetchnewPgCharges');

    #ppiwallet
    Route::get('/kyccharges', [adminppiwallet::class, 'kycCharges'])->name('admin.kyccharges');
    Route::post('/chargesAdd', [adminppiwallet::class, 'chargesAdd'])->name('chargesAdd');


    # mtb
    Route::get('/admin-mtbcharge/{id}', [Admin::class, 'adminmtbcharge'])->name('adminmtb');

    // my code 

    Route::get('/admin-advmtbcharge/{id}', [Admin::class, 'adminadvmtbcharge'])->name('adminmtb');

    Route::get('/admin-creditcard-charge/{id}', [Admin::class, 'admincreditcardcharge'])->name('admincreditcharge');
    Route::post('/advcreditcardSave', [Admin::class, 'advcreditcardSave'])->name('advcreditcardSave');







    Route::get('/advmtb-account/{id}', [Admin::class, 'advmtbAccount'])->name('advmtbAccount');
    Route::post('/advmtbAccVerifyCharge', [Admin::class, 'advmtbAccVerifyCharge'])->name('advmtbAccVerifyCharge');
    Route::post('/advmtbRateSave', [Admin::class, 'advmtbRateSave'])->name('advmtbRateSave');
    Route::post('/aepscomissionSave', [Admin::class, 'aepscomissionSave'])->name('aepscomissionSave');
    Route::post('/delete-aeps-charge', [Admin::class, 'deleteaepsCharge'])->name('deleteaepsCharge');
    Route::post('/aepsAccVerifyCharge', [Admin::class, 'aepsAccVerifyCharge'])->name('aepsAccVerifyCharge');


    Route::post('/advmtbaccountdelect', [Admin::class, 'advmtbAccountdelect'])->name('advmtbaccountdelect');


    // my code 


    Route::post('/mtbRateSave', [Admin::class, 'mtbRateSave'])->name('mtbRateSave');
    Route::get('/mtb-account/{id}', [Admin::class, 'mtbAccount'])->name('mtbAccount');
    Route::post('/mtbaccountdelect', [Admin::class, 'mtbAccountdelect'])->name('mtbaccountdelect');

    # ppi
// Route::get('/ppicharge/{id}',[Admin::class,'ppikCharges '])->name('ppicharge');

    Route::get('/ppicharge/{id}', [Admin::class, 'ppikCharges'])->name('ppicharge');
    ;


    Route::post('/ppiuserChargeSave', [Admin::class, 'ppiuserkChargeSave'])->name('ppiuserChargeSave');

    Route::get('/ppi-user-charge/{id}', [Admin::class, 'ppiUserCharge'])->name('ppi-user-charge');
    Route::get('/dmt-user-charge/{id}', [Admin::class, 'dmtUserCharge'])->name('dmt-user-charge');
    Route::post('/dmtAccountCharge', [Admin::class, 'dmtAccountCharge'])->name('dmtAccountCharge');
    Route::post('/dmtuCharge', [Admin::class, 'AdddmtuCharge'])->name('dmtuCharge');
    Route::post('/delete-dmt-charge', [Admin::class, 'deletedmtCharge'])->name('deletedmtCharge');









    // kyc payout charges
    Route::get('/kyc-payout-charge/{id}', [Admin::class, 'KycPayoutCharge'])->name('kyc-payout-charge');
    Route::post('/kycpayoutCharges', [Admin::class, 'kycpayoutCharges'])->name('kycpayoutCharges');
    Route::post('/kycpAccountCharge', [Admin::class, 'kycpAccountCharge'])->name('kycpAccountCharge');

    Route::post('/delete-kycPayout-charge', [Admin::class, 'deletepayotKycCharge'])->name('delete-kycPayout-charge');



    Route::get('ppi-user-charge', [Admin::class, 'ppiUserCharge'::class, 'ppiuserChargeSave'])->name('ppi-user-charge');
    Route::post('/ppiuCharge', [Admin::class, 'AddppiuCharge'])->name('ppiuCharge');
    Route::post('/delete-ppi-charge', [Admin::class, 'deletePpiCharge'])->name('deletePpiCharge');
    Route::post('/ppiAccountCharge', [Admin::class, 'ppiAccountCharge'])->name('ppiAccountCharge');
    Route::post('/mtbAccVerifyCharge', [Admin::class, 'mtbAccVerifyCharge'])->name('mtbAccVerifyCharge');


    Route::post('/delete-adv-charge', [Admin::class, 'deleteadvCharge'])->name('deleteadvCharge');


    Route::get('/admin-fetch-pgcharge/{item}/{cty}', [Admin::class, 'fetchpgcharge'])->name('fetchpgcharge');
    Route::get('/admin-fetch-packages/{pgcode}', [Admin::class, 'fetchPackages']);
    Route::post('/update-charges', [Admin::class, 'updateCharges'])->name('updateCharges');


    Route::post('/admin-update-user-plimit', [Admin::class, 'adminupdateuserplimit'])->name('admin.update.user.plimit');
    Route::post('/admin-update-user-details', [Admin::class, 'adminUpdateUserDetails'])->name('adminUpdateUserDetails');
    Route::get('/upgrade-member', [Admin::class, 'upgradeMember'])->name('upgradeMember');
    Route::get('/upgrade-member-inner', [Admin::class, 'upgradeMemberInner'])->name('upgradeMemberInner');
    Route::post('/admin-submit-upgrade-member/{type}', [Admin::class, 'submitUpgradeMember'])->name('submitUpgradeMember');

    Route::get('/upgrade-owner', [Admin::class, 'upgradeOwner'])->name('upgradeOwner');
    Route::get('/upgrade-owner-inner', [Admin::class, 'upgradeOwnerInner'])->name('upgradeOwnerInner');
    Route::get('/get-owner/{id}', [Admin::class, 'getOwner'])->name('getOwner');
    Route::post('/admin-submit-upgrade-owner', [Admin::class, 'submitUpgradeOwner'])->name('submitUpgradeOwner');

    Route::get('/lock-user-amount', [Admin::class, 'lockAmount'])->name('lockAmount');
    Route::post('/submit-lock-amount', [Admin::class, 'submitLockAmount'])->name('submitLockAmount');
    Route::get('/release-lock-amount', [Admin::class, 'releaseLockAmount'])->name('releaseLockAmount');
    Route::post('/submit-release-lock-amount', [Admin::class, 'submitReleaseLockAmount'])->name('submitReleaseLockAmount');
    Route::get('/admin-add-employee', [Admin::class, 'addEmployee'])->name('addEmployee');
    Route::post('/add-employee', [Admin::class, 'manageEmployee'])->name('manageEmployee');
    Route::get('/admin-manage-all-employee', [Admin::class, 'viewAllEmployee'])->name('viewAllEmployee');
    Route::get('/unauthorize', [Admin::class, 'unauthorize'])->name('unauthorize');
    Route::get('admin-remove-employee/{id}', [Admin::class, 'adminRemoveEmployee'])->name('adminRemoveEmployee');
    Route::post('admin-update-employee-previlege', [Admin::class, 'updateEmployeePrevilege'])->name('updateEmployeePrevilege');
    Route::get('/change-user-status/{type}/{id}', [Admin::class, 'changeUserStatus'])->name('changeUserStatus');


    Route::get('/manage-commission', [Admin::class, 'commission'])->name('commission');

    #transactions 
    Route::get('/admin-fetch-transactions/{type}', [Admin::class, 'adminFetchtransaction'])->name('adminFetchtransaction');

    Route::get('/admin-fetch-report', [Admin::class, 'reportindex'])->name('reportindex');
    Route::get('/admin-fetch-inner-report', [Admin::class, 'reportindexInner'])->name('reportindexInner');

    Route::post('/getRportsDetails', [Admin::class, 'getRports'])->name('getRports');

    Route::get('/admin-get-transaction/{type}', [Admin::class, 'adminGettransaction'])->name('adminGettransaction');
    Route::post('/check_status', [Admin::class, 'checkstatus'])->name('checkstatus');

    Route::get('/refund/{type}', [Admin::class, 'refundtxn'])->name('refund');
    Route::post('/refund-data/', [Admin::class, 'getDataReund'])->name('getDataReund');
    Route::post('/refund-Amount', [Admin::class, 'refundtxnAmount'])->name('refundAmount');
    Route::get('/transactions-receipt-details/{type}/{txnid}', [Admin::class, 'transactionReceiptDetails'])->name('transactionReceiptDetails');

    Route::get('service/index/{id}', [Admin::class, 'itrform'])->name('pservice_form.index');
    //Route::post('ajax-service-form',[Admin::class,'Ajax_Service_Form'])->name('pservice_form.ajax_service_form');


    Route::get('notifications', [Notifications::class, 'index'])->name('notification.index');
    Route::post('notifications-store', [Notifications::class, 'store'])->name('notification.store');
    Route::get('cron-notify', [Cron::class, 'cronNotify'])->name('cron.cron_notify');
});


// 
Route::get('/user-commission', [TestController::class, 'index']);
Route::get('/commission-test', [TestTwoController::class, 'dataGet']);
Route::get('/sync-api-billers', [BbpsController::class, 'syncApiBillers']);

//call back 





