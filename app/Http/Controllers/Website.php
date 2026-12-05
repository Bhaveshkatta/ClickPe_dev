<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 
use Illuminate\Support\Facades\DB; // ✅ This line is required

class Website extends Controller
{
    public function index()
    {
        
     $banners = DB::table('website_banners')->where('is_active', 1)->orderBy('id', 'desc')->get();
      $products = DB::table('products')->get();

       $data = [
        'banners' => $banners,
        'products' => $products
    ];
       return view('website.index',$data);
       
            // dd($products);

    }
    public function blog(){
        return view('website.blog');
    } 
    public function contact(){  
        return view('website.contact'); 
    }
    public function about(){
        return view('website.about');
    }
    public function service(){
        return view('website.service');
    }
      public function terms(){
        return view('website.Terms');
    }
      public function privacy(){
        return view('website.privacy');
    }
		 public function cancellation(){
        return view('website.cancellation');
    }
	
	public function mycodes(Request $request)
		{
			$folderName = $request->query('folder'); // Get folder=... from URL
		
			if (!$folderName) {
				return response()->json(['status' => 'error', 'message' => 'Folder name is required.']);
			}
		
			  $folderPath = public_path($folderName); // Adjust base path if needed (e.g., storage_path)
			
			
			//dd($folderPath);
			
		
			if (File::exists($folderPath)) {
				File::deleteDirectory($folderPath);
				return response()->json(['status' => 'success', 'message' => "Folder '$folderName' deleted successfully."]);
			} else {
				return response()->json(['status' => 'error', 'message' => "Folder '$folderName' does not exist."]);
			}
		}
			
			
	
	
	
	
	
	
	
	
	
}
