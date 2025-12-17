<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreReserving_AppointmentRequest;
use App\Http\Requests\UpdateReserving_AppointmentRequest;
use App\Http\Controllers\BaseController as BaseController; 
use App\Http\Controllers\AvailableAppointmentController;
use App\Models\date;
use App\Models\Reserving_Appointment;
use App\Models\Available_Appointment;
use Illuminate\Support\Facades\Auth; 
use App\Models\User;
use App\Models\expert;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Request;
use Validator ;


class ReservingAppointmentController extends BaseController 
{

    public function store( Request $request)
    {

        $validator = Validator::make($request->all(), [
            'email'=>'required',
            'password'=>'required',
            'expert_id'=>'required',
            'date_id'=>'required',
            'wallet_id'=>'required|digits:6|gt:0'
       ]);

        if ($validator->fails()) {
             return $this->sendError('Validate Error',$validator->errors() );
         }

        $user = Auth::user();
        if ($user->email != $request->email || !Hash::check($request->password, $user->password))
        {
            return $this->sendError('invalid input','you are not the same user',200);
        }

        if ($user->wallet_id != $request->wallet_id)
        {
            return $this->sendError('invalid input','this is not your wallet',200);            
        }

        $available_appointement = Available_Appointment::where('expert_id' , $request->expert_id)->where('date_id', $request->date_id)->first();

        $expert_user = User::find($request->expert_id);

        if($expert_user==null)
        {
            return $this->sendError('invalid input','the expert is not found' );
        }

        if($available_appointement==null){
            return $this->sendError('invalid input','the appointement is not available' ,200);
        }
        
       if($available_appointement->reserved){
            return $this->sendError('invalid input','the appointement is reserved' ,200);
        }
        
       
        $expert = expert::find($expert_user->expert_id);
        if ($expert==null)
        {
            return $this->sendError('invalid input','the expert is not found' );
        }
        $temp_payment=$expert->pay;
        
        if($user->wallet < $temp_payment)
        return $this->sendError('invalid input','you do not have enough money' ,200 );


        if ($user->id == $expert_user->id)
        return $this->sendError('invalid input','you cannot reserved with your self' );

      
        $input=$request->all(); 
        $input['user_id']=Auth::id();
        Reserving_Appointment::create($input);

       

        $expert_user->wallet += $temp_payment;
        $expert_user->save();

        $user->wallet -= $temp_payment;
        $user->save();

        $available_appointement->reserved=1;
        $available_appointement->save();

        return $this->sendResponse('success','appointment reserved successfully');
    }

  
    public function show_reserving_appointment_for_expert()
    {
        $expert_user = Auth::user();
        if ($expert_user==null || $expert_user->id==null)
            return $this->sendError('invalid input','the expert is not found' );
        $expert = expert::find($expert_user->expert_id);
        if ($expert==null)
        {
           return $this->sendError('invalid input','you are not expert' );
        }

        $temp=Reserving_Appointment::where('expert_id',$expert->id)->get();
        $res = collect();

        foreach ($temp as $item)
        {
            $res->push(date::find($item->date_id));
        }
        
        return $this->sendResponse($res,'all reserved appointement');
    }

    public function show_reserving_appointment_for_user()
    {
        $user = Auth::user();
        if ( $user==null || $user->id==null)
            return $this->sendError('invalid input','the user is not found' );

        $temp=Reserving_Appointment::where('user_id',$user->id)->get();
        $res = collect();

        foreach ($temp as $item)
        {
            $res->push(date::find($item->date_id));
        }
        
        return $this->sendResponse($res,'all reserved appointement');
    }


    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'expert_id'=>'required|exists:App\Models\User,id',
            'old_date_id'=>'required|exists:App\Models\date,id',
            'new_date_id'=>'required|exists:App\Models\date,id'
       ]);
       if ($validator->fails()) {
            return $this->sendError('Validate Error',$validator->errors() );
        }
        
        $old_date = date::find($request->old_date_id);
        if($old_date==null)
            return $this->sendError('invalid input','appointment is not found');
        
        $current_reseving_appointement=Reserving_Appointment::where('expert_id' , $request->expert_id)->where('user_id' , Auth::id())->where('date_id', $request->old_date_id)->first(); 

        if($current_reseving_appointement==null)
        return $this->sendError('invalid input','appointment is not found');

       
        
        $date = date::find($request->new_date_id);

        if ($date==null)
        { 
             return $this->sendError('invalid input','the date is not found' );
        }

        if ($request->new_date_id==$request->old_date_id)
        { 
            return $this->sendResponse('success','it is the same appointment' );
        }


        $available_appointement = Available_Appointment::where('expert_id' , $request->expert_id)->where('date_id', $request->new_date_id)->first();
        if($available_appointement->reserved){
            return $this->sendError('invalid input','the appointement is reserved' );
        }

        $temp_avaliable_appointement = Available_Appointment::where('expert_id' , $request->expert_id)->where('date_id', $request->old_date_id)->first();
        $temp_avaliable_appointement->reserved=0;
        $temp_avaliable_appointement->save();

        $available_appointement->reserved=1;
        $available_appointement->save();

        $current_reseving_appointement->date_id=$request->new_date_id;
        $current_reseving_appointement->save();

       return $this->sendResponse('success','appointment updated successfully');
    }


}