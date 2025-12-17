<?php

namespace App\Http\Controllers;

use App\Models\Available_Appointment;
use App\Models\expert;
use App\Models\Reserving_Appointment;
use App\Models\User;
use App\Models\Expertise;
use App\Models\Expert_Expertise;
use App\Models\user_expertise;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\UserController;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Request;
use App\Http\Requests\StoreexpertRequest;
use App\Http\Requests\UpdateexpertRequest;
use App\Http\Controllers\BaseController as BaseController;
use Validator;
use Illuminate\Support\Facades\Auth;

class ExpertController extends BaseController
{
    public function index()
    {
        $expert = expert::all();
         if ($expert==null)
             return $this->sendResponse('', 'there is no expert to view' );
        foreach ($expert as $item)
        {
            $user = User::find($item->user_id);
            if ($user == null)
                {
                    continue;
                }
            $item->id = $user->id;
            $item->name = $user->name;
            $item->email = $user->email;
            $item->profile_photo = $user->profile_photo;
            $item->description = $user->description;
            $item->phone_number = $user->phone_number;
            $item->addresse = $user->addresse;
            $item->wallet = $user->wallet;
            $item->language = $user->language;
            $item->timestamps = $user->timestamps;

            $all_expertise = Expert_Expertise::all();
            $collection_expertise = collect();
            foreach ($all_expertise as $x)
            {
                if($x!=null && $x->expert_id== $user->id)
                {
                    $collection_expertise->push($x->expertise_id);
                }
            }
            $collection = collect();
            foreach ($collection_expertise as $x) {
                if ($x == null) continue;
                $temp = Expertise::find($x);
                if ($temp==null)continue;
                $collection->push($temp->type);
            }
            $item->expertise = $collection->all();
        }
        return $this->sendResponse($expert, 'all expert' );
    }

    public function expert_of_expertise($expertise_id)
    {
        $expertise = Expertise::find($expertise_id);

        if ($expertise==null)
        {
            return $this->sendError('expertise not found!' );

        }
        $res = Expert_Expertise::where('expertise_id' , $expertise_id)->get();
        if ($res==null)             
             return $this->sendResponse('', 'there is not any expert to view' );
        foreach ($res as $item)
        {
            $user = User::find($item->expert_id);
            if ($user == null)
                continue;
            $expert = expert::find($user->expert_id);
            if ($expert == null)
                continue;
            $item->id = $user->id;
            $item->name = $user->name;
            $item->email = $user->email;
            $item->profile_photo = $user->profile_photo;
            $item->description = $user->description;
            $item->phone_number = $user->phone_number;
            $item->addresse = $user->addresse;
            $item->wallet = $user->wallet;
            $item->language = $user->language;
            $item->rate = $expert->rate;
            $item->rate_counter = $expert->rate_counter;
            $item->pay = $expert->pay;   
            
            $all_expertise = Expert_Expertise::all();
            $collection_expertise = collect();
            foreach ($all_expertise as $x)
            {
                if($x!=null && $x->expert_id== $user->id)
                {
                    $collection_expertise->push($x->expertise_id);
                }
            }
            $collection = collect();
            foreach ($collection_expertise as $x) {
                if ($x == null) continue;
                $temp = Expertise::find($x);
                if ($temp==null)continue;
                $collection->push($temp->type);
            }
            $item->expertise = $collection->all();
        }
        return $this->sendResponse($res, 'experts retrieved Successfully!' ); 
    }




    public  function show($id)
    {
        $user = User::find($id);
        if ($user==null)
        {
            return $this->sendError('User not found!' );
        }
        $input = $user;
        if ($user->expert_id==null)
             return $this->sendError('invalid input', 'this user is not expert' );
        $expert=Expert::find($user->expert_id);
        $input->rate = $expert->rate;
        $input->rate_counter = $expert->rate_counter;
        $input->pay = $expert->pay;

        $all_expertise = Expert_Expertise::where('expert_id',$user->id)->get();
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

    public function search( Request $request )
    {
        $validator = Validator::make($request->query(),[
           'search'=>'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError('Validation error' , $validator->errors());
        }
        $s = $request->query('search');
       
        $users = User::where('name', 'like', "%$s%")->where('expert_id','!=',null)->get();
        $expertises = Expertise::where('type', 'like', "%$s%")->get();


        $res = collect();
        $ids = collect();
        foreach ($users as $item)
        {
            $ids->push($item->id);
        }

        foreach ($expertises as $item)
        {
            $experts_for_this_expertises = Expert_Expertise::where('expertise_id', $item->id)->get();
            foreach ($experts_for_this_expertises as $x)
            {
                if (!in_array($x->expert_id,$ids->all()))
                {
                    $ids->push($x->expert_id);
                }
            }
        }
        
        foreach ($ids as $id)
        {
            $x = $this->show($id);
            $x = $x->getData();
            $x = $x->data;

            
            $res->push($x);
        }

        if ($res->isEmpty())
        {
            return $this->sendResponse('there is not any result','search result' );

        }

        return $this->sendResponse($res, 'search result' );
    }
    public function show_my_profile()
    {
        
        $id = Auth::id();
        $user = Auth::user();
        if ($user==null)
        {
            return $this->sendError($id );
        }
        $input = $user;
        if ($user->expert_id != null) {
            $expert = Expert::find($user->expert_id);
            $input->rate = $expert->rate;
            $input->rate_counter = $expert->rate_counter;
            $input->pay = $expert->pay;

            $all_expertise = Expert_Expertise::where('expert_id', $user->id)->get();
            $collection = collect();
            if ($all_expertise != null) {
                foreach ($all_expertise as $x) {
                    $temp = Expertise::find($x->expertise_id);
                    if ($temp != null)
                        $collection->push($temp->type);
                }
            }
            $input->expertise = $collection->all();
        }
        else
        {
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
        }
        return $this->sendResponse($input, 'user retireved Successfully!' );
    
    }


    public function update(Request $request)
    {
        $user = Auth::user();
        if (is_null($user))
        {
            return $this->sendError('User not found!' );
        }
        $input = $request->all();
        $validator = Validator::make($input,[
            'email'=>'email',
            'phone_number'=>'digits:10|starts_with:09',
            'profile_photo'=>'image',
            'language' => [Rule::in(['ar', 'en'])],

        ]);
        if ($validator->fails()) {
            return $this->sendError('Validation error' , $validator->errors());
        }
        if ($user==null)
            return $this->sendError('User not found!' );

        if ($request->email != null) {
            $x = User::where('email', $request->email)->first();
            if ($x != null && $x->id != $user->id) {
                return $this->sendError('email is used');
            }
            $user->email = $request->email;
        }
        if ($request->name!=null)
              $user->name = $request->name;
         if ($request->phone_number!=null)
        {
            $user->phone_number = $request->phone_number;
        }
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
       
        if ($request->addresse!=null)
        {
            $user->addresse = $request->addresse;
        }
        
        if ($request->language!=null)
        {
            $user->language= $request->language;
        }
        
        $user->save();
       
        $input = $user;
        if ($user->expert_id != null) {
            $expert = expert::find($user->expert_id);
            if ($request->pay != null) {
                $expert->pay = $request->pay;
                $input->pay = $expert->pay;
                $expert->save();
            }

            if ($request->expertise != null) {
                $old_expertise = Expert_Expertise::where('expert_id', Auth::id())->get();

                foreach ($old_expertise as $item) {
                    $temp = Expertise::find($item->expertise_id)->first();
                    if (!in_array($temp->type, $request->expertise))
                        $item->delete();
                }

                foreach ($request->expertise as $item) {
                    $x = Expertise::where('type', $item)->first();
                    if ($x == null) {
                        continue;
                    }
                    $x = $x->id;
                    $y = [
                        'expert_id' => $user->id,
                        'expertise_id' => $x,
                        'details' => null
                    ];
                    if (!in_array($y, $old_expertise))
                        Expert_Expertise::create($y);
                }
            }


        }
        return $this->sendResponse($input, 'user updated Successfully!' );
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
        $user->delete();
        return $this->sendResponse($user, 'user deleted Successfully!' );
    }
}
