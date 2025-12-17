<?php

namespace App\Http\Controllers;

use App\Models\Available_Appointment;
use App\Http\Requests\StoreAvailable_AppointmentRequest;
use App\Http\Requests\UpdateAvailable_AppointmentRequest;
use App\Http\Controllers\BaseController as BaseController;
use App\Models\expert;
use App\Models\Expertise;
use Symfony\Component\HttpFoundation\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Date;
use App\Models\User;
use Validator;

class AvailableAppointmentController extends BaseController
{


    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
             'date_id'=>'required'
        ]);
        if ($validate->fails()) {
            return $this->sendError('Validate Error',$validate->errors() );
        }
        $date = Date::find($request->date_id)->first();
        if ($date==null)
            return $this->sendError('invalid input','the date is not found' );
        $user = Auth::user();
        if ($user->expert_id == null)
            return $this->sendError('invalid input','you do not have rights, you should be expert' );
            $temp=Available_Appointment::where('date_id',$request->date_id)->where('expert_id',$user->id)->first();
        if ($temp != null)
              return $this->sendError('invalid input','the appointment is exist' );
         $input = [
            'date_id'=>$request->date_id,
            'expert_id'=>$user->id
        ];
        Available_Appointment::create($input);
        return $this->sendResponse('success','available appointement add successfuly');
    }

    public function show($id)
    {
       $user = User::find($id);
       if ($user==null || $user->expert_id==null)
           return $this->sendError('invalid input','the expert is not found' );
        $temp=Available_Appointment::where('expert_id',$id)->where('reserved',0)->get();
        $res = collect();
        foreach ($temp as $item)
        {
            $res->push(date::find($item->date_id));
        }
        return $this->sendResponse($res,'all available appointement');
    }

    public function show_my_available_appointmen()
    {
       $user = Auth::user();
       if ($user==null || $user->expert_id==null)
           return $this->sendError('invalid input','you are not expert' );
        $temp=Available_Appointment::where('expert_id',$user->id)->where('reserved',0)->get();
        $res = collect();
        foreach ($temp as $item)
        {
            $res->push(date::find($item->date_id));
        }
        return $this->sendResponse($res,'all my available appointement');
    }
    public function update(Request $request)
    {
       
        $validate = Validator::make($request->all(), [
            'date_id'=>'required'
       ]);
       if ($validate->fails()) {
           return $this->sendError('Validate Error',$validate->errors() );
       }
       foreach ($request->date_id as $item)
       {
            $date = date::find($item)->first();
            if ($date==null)
                return $this->sendError('invalid input','the date is not found' );
       }
       $user = Auth::user();
       if ($user->expert_id == null)
           return $this->sendError('invalid input','you do not have rights, you should be expert' );
        $old = Available_Appointment::where('expert_id', $user->id)->get();
        $old_date = collect();
        foreach ($old as $item)
        {
            $old_date->push($item->date_id);
        }
        $new = $request->date_id;
        foreach ($old_date as $item)
        {
            if (!in_array($item, $new))
            {
                $temp = Available_Appointment::where('date_id', $item)->first();
                if ($temp->reserved)
                {
                    $d = date::find($item);
                    return $this->sendError('invalid input',"you cannot delete this appointment: $d->start_hours_24:$d->minutes , it is reserved" ); 
                }

            }
        }
        foreach ($old_date as $item)
        {
            if (!in_array($item, $new))
            {
                Available_Appointment::where('date_id', $item)->delete();
            }
        }
        foreach ($new as $item)
        {
            if (!in_array($item, $old_date->all() ))
            {
                $input = [
                    'date_id'=>$item,
                    'expert_id'=>$user->id
                ];
                Available_Appointment::create($input);   
            }
               
        }
        return $this->sendResponse('success','available appointement update successfuly');
    }

   
    public function destroy($id)
    {
      
        $temp=Available_Appointment::where('expert_id', Auth::id())->where('date_id', $id)->first();
        if ($temp==null)
        {
            return $this->sendError('invalid input','the date is not found' );
        }
        if($temp->reserved)
        {
            $d = date::find($temp->date_id);
            return $this->sendError('invalid input',"you do not delete this appointment: $d->start_hours_24:$d->minutes , it is reserved" ); 
        }
        $temp->delete();
        return $this->sendResponse('success','available appointement delete successfuly');
    }
}
