<?php

namespace App\Http\Controllers;

use App\Models\date;
use App\Http\Requests\StoredateRequest;
use App\Http\Requests\UpdatedateRequest;
use App\Http\Controllers\BaseController as BaseController;
use Symfony\Component\HttpFoundation\Request;
use Validator;

class DateController extends BaseController
{
 
    public $days=["Saturday" , "Sunday",  "Monday", "Tuesday", "Wednesday", "Thursday",  "Friday"];
    public function index()
    {
        $dates=Date::all();
        return $this->sendResponse($dates, 'dates get successfuly');
    }

   
    public function date_for_day(Request $request)
    {
        $validator = Validator::make($request->query(),[
            'day'=>'required'
         ]);
         if ($validator->fails()) {
             return $this->sendError('Validation error' , $validator->errors());
         }
         $day = $request->query('day');

        
        if ($day==null)
            return $this->sendError('invalid input', 'day is required');
        if (!in_array($day,$this->days))
            return $this->sendError('invalid input', 'day is invalid, please enter one of: {Saturday , Sunday ,  Monday , Tuesday , Wednesday , Thursday ,  Friday}');
        $res = Date::where('day', '=' ,$day)->get();
        return $this->sendResponse($res, 'dates get successfuly');
    }
    
    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            "day"=>"required",
            "start_hours_24"=>"required|lte:23|gte:0",
            "minutes"=>"required|lte:59|gte:0"
        ] );   
        if ($validate->fails()) {
            return $this->sendError('Validate Error',$validate->errors() );
        }
        if (!in_array($request->day,$this->days))
        {
            return $this->sendError('invalid input', 'day is invalid, please enter one of: {Saturday , Sunday ,  Monday , Tuesday , Wednesday , Thursday ,  Friday}');
        }
        $date = Date::where('day', $request->day)->where('start_hours_24', $request->start_hours_24)->where('minutes', $request->minutes)->first();
        if ($date==null)
        {
            Date::create($request->all());
            return $this->sendResponse('success', 'dates add successfuly');
        }
        return $this->sendError('error', 'dates is exist');
    }


    public function update(Request $request,   $id)
    {

        $validate = Validator::make($request->all(), [
            "day"=>"required",
            "start_hours_24"=>"required|lte:23|gte:0",
            "minutes"=>"required|lte:59|gte:0"
        ] );   
        if ($validate->fails()) {
            return $this->sendError('Validate Error',$validate->errors() );
        }
        if (!in_array($request->day,$this->days))
        {
            return $this->sendError('invalid input', 'day is invalid, please enter one of: {Saturday , Sunday ,  Monday , Tuesday , Wednesday , Thursday ,  Friday}');
        }
        $old = Date::find($id);
        if ($old==null)
             return $this->sendError('invalid input','date is not found');
        $new = Date::where('day', $request->day)->where('start_hours_24', $request->start_hours_24)->where('minutes', $request->minutes)->first();
        if ($new!=null&& $new!=$old)
            return $this->sendError('invalid input','new date is exist');
        $old->day = $request->day;
        $old->start_hours_24 = $request->start_hours_24;
        $old->minutes = $request->minutes;
        $old->save();
        return $this->sendResponse('success', 'date update successfuly');
    }

    public function destroy( $id)
    {
        $date = Date::find($id);
        if ($date==null)
             return $this->sendError('invalid input','date is not found');
        $date->delete();
        return $this->sendResponse('success', 'date delete successfuly');
    }
}
