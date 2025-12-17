<?php

namespace App\Http\Controllers;

use App\Models\Expertise;
use App\Http\Requests\StoreExpertiseRequest;
use App\Http\Requests\UpdateExpertiseRequest;
use GuzzleHttp\Promise\Create;
use Symfony\Component\HttpFoundation\Request;
use Validator;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BaseController as BaseController;


class ExpertiseController extends BaseController
{
  
    public function index()
    {
        $expertise = Expertise::all();
        return $this->sendResponse($expertise, 'expertise retrieved Successfully!' );
    }

 
    public function store(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input,[
            'type'=>'required|unique:App\Models\Expertise,type'
        ]);
        if ($validator->fails()) {
            return $this->sendError('Validate Error',$validator->errors() );
        }

        $expertise = Expertise::create($input);
        return $this->sendResponse($expertise, 'expertise added Successfully!' );
    }


    public function update(Request $request, $id)
    {
        $input = $request->all();
        $validator = Validator::make($input,[
            'type'=>'required|unique:App\Models\Expertise,type'
        ]);
        if ($validator->fails()) {
            return $this->sendError('Validation error' , $validator->errors());
        }
        $expertise = Expertise::find($id);
        if ($expertise==null)
        {
            return $this->sendError('Validation error' , 'expertise is not found');
        }
        $expertise->type = $input['type'];
        $expertise->save();

        return $this->sendResponse($expertise, 'Post updated Successfully!' );

    }

    public function destroy($id)
    {
        $expertise = Expertise::find($id);
        if ($expertise==null)
        {
            return $this->sendError('Validation error' , 'expertise is not found');
        }
        $expertise->delete();
        return $this->sendResponse($expertise, 'Post deleted Successfully!' );

    }
}
