<?php

namespace App\Http\Controllers;

use Auth;
use QrCode;
use App\User;
use DataTables;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Validator;

class CommonController extends Controller
{
    //
    public function generate_qrcode(Request $request){
        try{
            if(isset($request->qrcode)){
                $qrcode = QrCode::format('png')
                        ->size(200)->errorCorrection('H')
                        ->generate($request->qrcode);

                return response()->json(['result' => "1", 'qrcode' => "data:image/png;base64," . base64_encode($qrcode)]);
            }
            else{
                return response()->json(['result' => "0"]);
            }
        }
        catch(\Exception $e){
            return response()->json(['result' => "0"]);
        }
    }

    public function iframe_request(Request $request){ // FOR IFRAME
        $user = User::where('employee_id', $request->emp_id)
        ->where('username', $request->username)
        ->first();

        
        if(isset($user->id)){
            Auth::loginUsingId($user->id);
		    return View::make('shipmentconfirmation')->with('iframe', 1);
        }
        else{
            return View::make('welcome');
        }
    }
}
