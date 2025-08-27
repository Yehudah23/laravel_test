<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class Usercontroller extends Controller
{
    public function register(){
    return view('users.register');
}
public function registerUser(Request $request){
$validation=Validator::make($request->all(),[
    'fullname'=>'required',
    'email'=>'required|email',
    'phonenumber'=>'numeric',
    'password'=>'required|min:6',
    'role'=>'required'
    
]);
if($validation->fails()){
    return json_encode([
        'status'=>201,
        'message'=>$validation->errors()->first()
    ]);

}
else{
  
    $email=User::where('email',$request->email)->first();
    if($email){
        $res=[
            'status'=>202,
            'message'=>'email already exists'
        ];
        return json_encode(($res));
        
    }
    else{
      
    $storeUser=new User();
    $storeUser->name = $request->fullname;
    $storeUser->email=$request->email;
    $storeUser->phonenumber = $request->phonenumber;
    $storeUser->password =Hash::make($request->password);
    $storeUser->role = $request->role;
    $storeUser->remember_token =$request->_token;
    $save=$storeUser->save();
     if($save){
       
           return json_encode([
        'status'=>204,
        'message'=> 'successful application'
    ]);
    } 
    else{
           return json_encode([
        'status'=>501,
        'message'=>'error occured, try again!'
    ]);
       
    }
}
    


}
}
}
