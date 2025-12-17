<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Available_Appointment;
use App\Models\expert;
use App\Models\Reserving_Appointment;
use App\Models\User;
use App\Models\Expertise;
use App\Models\Expert_Expertise;
use App\Models\User_Expertise;
use Illuminate\Validation\Rule;
use Validator;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BaseController as BaseController;

class UserController extends BaseController
{
    public function index()
    {
        $user = User::all();
         if ($user==null)
             return $this->sendResponse('', 'there is no user to view' );
       
        return $this->sendResponse($user, 'all users' );
    }
    public function show($id)
    {
        $user = User::find($id);
        if ($user==null)
        {
            return $this->sendError('User not found!' );
        }
        $input = $user;
        $all_expertise = user_expertise::where('user_id', $user->id)->get();
        $collection = collect();
        if ($all_expertise != null) {
            foreach ($all_expertise as $x) {
                $temp = Expertise::find($x->expertise_id);
                if ($temp != null)
                    $collection->push($temp->type);
            }
        }
        $input->expertise = $collection->all();
        return $this->sendResponse($input, 'user retireved Successfully!' );
    }

     public function show_my_profile()
    {

        $user = Auth::user();
        if ($user==null)
        {
            return $this->sendError("user=$user" );
        }
        $input = $user;
        $all_expertise = user_expertise::where('user_id', $user->id)->get();
        $collection = collect();
        if ($all_expertise != null) {
            foreach ($all_expertise as $x) {
                $temp = Expertise::find($x->expertise_id);
                if ($temp != null)
                    $collection->push($temp->type);
            }
        }
        $input->expertise = $collection->all();
        return $this->sendResponse($input, 'user retireved Successfully!' );
    }

    

    public function update(Request $request)
    {
//        return $this->sendResponse($request->all(), 'user updated Successfully!' );

        $user = Auth::user();
        $validator = Validator::make($request->all(),[
            'email'=>'email',
            'phone_number'=>'digits:10|starts_with:09',
            'profile_photo'=>'image',
            'language' => [Rule::in(['ar', 'en'])],
        ]);
        if ($validator->fails()) {
            return $this->sendError('Validation error' , $validator->errors());
        }
        if ($request->email != null) {
            $x = User::where('email', $request->email)->first();
            if ($x != null && $x->id != $user->id) {
                return $this->sendError('email is used');
            }
            $user->email = $request->email;
        }
        if ($request->name!=null)
              $user->name = $request->name;
         if ($request->profile_photo!=null)
        {
            $photo = $request->file('profile_photo');
            if ($photo != null) {
                $newPhoto = time() . $photo->getClientOriginalName();
                $photo->move('uploads/profile_photo', $newPhoto);
                $user->profile_photo = "/uploads/profile_photo/$newPhoto";
            }
        }
        if ($request->description!=null)
        {
            $user->description = $request->description;
        }
        if ($request->phone_number!=null)
        {
            $user->phone_number = $request->phone_number;
        }
        if ($request->addresse!=null)
        {
            $user->addresse = $request->addresse;
        }

        if ($request->language!=null)
        {
            $user->language = $request->language;
        }
        
        $user->save();

        return $this->sendResponse($user, 'user updated Successfully!' );
    }

    public function destroy()
    {
        $user = Auth::user();
        if (is_null($user))
        {
            return $this->sendError('User not found!' );
        }
        $errorMessage = [] ;
      
        if ($user->expert_id!=null)
        {
            $expert = Expert::find($user->expert_id);
            Expert_Expertise::where('expert_id', $user->id)->delete();
            Available_Appointment::where('expert_id', $user->id)->delete();
            Reserving_Appointment::where('expert_id', $user->id)->delete();
            $expert->delete();
        }
        else
        {
            User_Expertise::where('user_id', $user->id)->delete();
            Reserving_Appointment::where('user_id', $user->id)->delete();
        }
        $user->delete();
        return $this->sendResponse($user, 'user deleted Successfully!' );

    }

    public function change_language(Request $request)
    {
        $validator = Validator::make($request->all(),[
             'language' => [Rule::in(['ar', 'en'])],
        ]);
        if ($validator->fails()) {
            return $this->sendError('Validation error' , $validator->errors());
        }
        $user = Auth::user();
        $user->language = $request->language;
        $user->save();
        return $this->sendResponse($user->language, 'language changed Successfully!' );
    }

    public function get_language()
    {
        $user = Auth::user();
        return $this->sendResponse($user->language, 'language return Successfully!' );
    }

    public function wallet_info()
    {
        $user = Auth::user();
        $res['wallet_id']=$user->wallet_id;
        $res['balance']=$user->wallet;
        return $this->sendResponse($res, 'wallet info return Successfully!' );
    }
}
