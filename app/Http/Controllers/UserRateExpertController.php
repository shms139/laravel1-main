<?php

namespace App\Http\Controllers;

use App\Models\User_Rate_Expert;
use App\Http\Requests\StoreUser_Rate_ExpertRequest;
use App\Http\Requests\UpdateUser_Rate_ExpertRequest;
use Facade\Ignition\Support\Packagist\Package;
use Symfony\Component\Console\Input\Input;
use Symfony\Component\HttpFoundation\Request;
use App\Http\Controllers\BaseController as BaseController;
use App\Models\expert;
use App\Models\User;
use Validator;
use Illuminate\Support\Facades\Auth;


class UserRateExpertController extends BaseController
{
   
    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'expert_id'=>'required',
            'rate'=>'required|gte:1|lte:5'
        ]);
        if ($validate->fails())
        {
            return $this->sendError('Validation error' , $validate->errors());
        }
        $user_id = Auth::id();
        $expert_id = $request->expert_id;
        $rate = $request->rate;
        $input =[
            'user_id'=>$user_id,
            'expert_id'=>$expert_id,
            'rate'=>$rate
        ];
        $user = User::find($user_id);
        $temp = User::find($expert_id);
        if ($temp == null)
           return $this->sendError("invalid input", "expert is not found");
        $expert = expert::find($temp->expert_id);
        if ($user==null)
        {
            return $this->sendError("invalid input", "user is not found");
        }
        if ($expert==null)
        {
            return $this->sendError("invalid input", "expert is not found");
        }
        if ($user->id==$expert_id)
        {
            return $this->sendError("invalid input", "you cannot rated your self");
        }
        $old_rate = User_Rate_Expert::where('user_id',  $user_id)->where('expert_id', $expert_id)->first();
        if ($old_rate==null)
        {
            $new_rate = User_Rate_Expert::create($input);
            if ($expert->rate==null)
            {
                $expert->rate = $rate;
                $expert->rate_counter = 1;
            } else {
                $temp = $expert->rate * $expert->rate_counter + $rate;
                $expert->rate_counter++;
                $expert->rate = $temp / $expert->rate_counter;
            }
            $expert->save();
            return $this->sendResponse('success', 'rate create successfully');

        }

        $temp = $expert->rate * $expert->rate_counter + $rate - $old_rate->rate;
        $expert->rate = $temp / $expert->rate_counter;
        $expert->save();
        $old_rate->rate = $rate;
        $old_rate->save();
        return $this->sendResponse('success', 'rate update successfully');
    }
}
