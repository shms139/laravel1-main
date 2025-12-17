<?php

namespace App\Http\Controllers;

use App\Models\Available_Appointment;
use App\Models\expert;
use App\Models\Expertise;
use App\Models\date;
use App\Models\Expert_Expertise;
use App\Models\user_expertise;
use Illuminate\Http\Request;
use App\Http\Controllers\BaseController as BaseController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;
use Validator;

class AuthController extends BaseController
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:App\Models\User,email',
            'password' => 'required',
            'c_password' => 'required|same:password',
            'type' => 'required',
            'expertise' => 'required',
            'available_appointment'=>'required_if:type,expert',
            'phone_number'=>'digits:10|starts_with:09',
            'profile_photo'=>'image',
            'language' => [Rule::in(['ar', 'en'])],
        ]);
        if ($validator->fails()) {
            return $this->sendError('Validate Error',$validator->errors() );
        }
        $input=[
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'expert_id'=>null
        ];
        $input['password'] = Hash::make($input['password']);
      
        if ($request->phone_number!=null)
        {
            $input['phone_number'] = $request->phone_number;
        }
        if ($request->profile_photo!=null)
        {
            $photo = $request->file('profile_photo');

            if ($photo != null) {
                $newPhoto = time() . $photo->getClientOriginalName();
                $photo->move('uploads/profile_photo', $newPhoto);
                $input['profile_photo'] = "/uploads/profile_photo/$newPhoto";
            }
        }
        if ($request->description!=null)
        {
            $input['description'] = $request->description;
        }
       
        if ($request->addresse!=null)
        {
            $input['addresse'] = $request->addresse;
        }
        
        if ($request->language!=null && in_array($request->language,['ar','en']))
        {
            $input['addresse'] = $request->addresse;
        }
        $wallet_id = rand(100000, 999999);
        while (1) {
            $temp_wallet = User::where('wallet_id', $wallet_id)->first();
            if ($temp_wallet == null)
                break;
            $wallet_id = rand(100000, 999999);
        }
        $input['wallet_id'] = $wallet_id;
        $user = User::create($input);
        if ($request->type == 'expert' && $user!=null)
        {
            $y = [
                'user_id'=>$user->id,
                'pay'=>5
            ];
            if ($request->pay != null)
                $y['pay'] = $request->pay;
            $x = expert::create($y);
            $user->expert_id = $x->id;
            $user->save();
        }



        foreach($request->expertise as $item)
        {

            $x = Expertise::where('type', $item)->first();

            if ($x == null) {
                continue;
            }

            $x = $x->id;

            if ($user['expert_id']==null)
            {
                $y = [
                    'user_id'=>$user->id,
                    'expertise_id'=>$x
                ];
                 user_expertise::create($y);
            }
            else
            {
                $y = [
                    'expert_id'=>$user->id,
                    'expertise_id'=>$x,
                    'details'=>null
                ];
                 Expert_Expertise::create($y);
            }
        }


        if ($request->type=='expert')
        {
            foreach ($request->available_appointment as $item)
            {
                $date = date::find( $item);
                if ($date == null)
                    continue;
    
                $temp = [
                    'expert_id'=>$user->id,
                    'date_id'=>$item,
                    'reserved'=>0
                ];
                Available_Appointment::create($temp);
        
            }
        }
        $success['token'] = $user->createToken('MuhammedEssa')->accessToken;
        $success['name'] = $user->name;
        return $this->sendResponse($success, 'User registered Successfully!' );
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError('Validate Error',$validator->errors() );
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password]))
        {
            $user = Auth::user();
            $success['language'] = $user->language;
            $success['token'] = $user->createToken(')backEnd_laravel(2022-2023')->accessToken;
            $success['name'] = $user->name;
            return $this->sendResponse($success, 'User Login Successfully!' );
        }
        return $this->sendError('Unauthorised', ['email or password are wrong']);
    }



    
    public function logout(Request $request)
    {
        $token = $request->user()->token();
        $token->revoke();
        return $this->sendResponse('success logout', 'you have successfully logout');
    }    
}