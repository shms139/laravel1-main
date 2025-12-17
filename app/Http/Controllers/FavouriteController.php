<?php



namespace App\Http\Controllers;

use App\Models\Expertise;
use App\Models\Expert_Expertise;
use App\Models\Favourite;
use App\Http\Requests\StoreFavouriteRequest;
use App\Http\Requests\UpdateFavouriteRequest;
use Ramsey\Collection\Collection;
use Symfony\Component\HttpFoundation\Request;
use App\Http\Controllers\BaseController as BaseController;
use App\Models\expert;
use App\Models\User;
use Validator;
use Illuminate\Support\Facades\Auth;

class FavouriteController extends BaseController
{
   

    public function index()
    {
        $result = collect();
        $user_id=Auth::id();
        $myfav = Favourite::where('user_id', $user_id)->get();
        foreach($myfav as $x)
        {
            $user = User::find($x->expert_id);
            $expert = expert::find($user->expert_id);
            if ($expert == null)
                continue;
            $temp = $user;
            $temp->rate = $expert->rate;
            $temp->rate_counter = $expert->rate_counter;
            $temp->pay = $expert->pay;
            $all_expertise = Expert_Expertise::where('expert_id',$user->id)->get();
            $collection = collect();
            if ($all_expertise != null) {
                foreach ($all_expertise as $x) {
                    $item = Expertise::find($x->expertise_id);
                    if ($item != null)
                        $collection->push($item->type);
                }
            }
            $temp->expertise = $collection;
            $result->push($temp);
        }
        return $this->sendResponse( $result,'favourite list');
    }


    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'expert_id'=>'required'
        ]);
        if ($validate->fails())
        {
            return $this->sendError('Validation error' , $validate->errors());
        }
        $user_id=Auth::id();
        $expert_id = $request->expert_id;
        $input = [
            'user_id'=>$user_id,
            'expert_id'=>$expert_id
        ];
        $user = Auth::user();
        $expert = User::find($expert_id);
        if ($expert==null|| $expert->expert_id==null)
        {
            return $this->sendError("invalid input", "expert is not found");
        }
        if ($expert_id==$user_id)
        {
            return $this->sendError("invalid input", "you can not add yourself");
        }
        $item=Favourite::where('expert_id', $expert_id)->where('user_id', $user_id)->first();
        if ($item!=null)
        {
            return $this->sendError("invalid input", "the expert has added before");
        }
        Favourite::create($input);
        return $this->sendResponse('success', 'add to favourite successfully');
    }

   
  

    public function destroy($id)
    {
       
        $user_id=Auth::id();
        $expert_id = $id;
        $item=Favourite::where('expert_id', $expert_id)->where('user_id', $user_id)->first();
        if ($item==null)
        {
            return $this->sendError("invalid input", "there is not such that expert in favourite");
        }
        $item->delete();
        return $this->sendResponse('success', 'delete from favourite successfully');

    }
}
