<?php

namespace App\Http\Controllers;

use App\Models\user_expertise;
use App\Http\Requests\Storeuser_expertiseRequest;
use App\Http\Requests\Updateuser_expertiseRequest;

class UserExpertiseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Storeuser_expertiseRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Storeuser_expertiseRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\user_expertise  $user_expertise
     * @return \Illuminate\Http\Response
     */
    public function show(user_expertise $user_expertise)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\user_expertise  $user_expertise
     * @return \Illuminate\Http\Response
     */
    public function edit(user_expertise $user_expertise)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Updateuser_expertiseRequest  $request
     * @param  \App\Models\user_expertise  $user_expertise
     * @return \Illuminate\Http\Response
     */
    public function update(Updateuser_expertiseRequest $request, user_expertise $user_expertise)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\user_expertise  $user_expertise
     * @return \Illuminate\Http\Response
     */
    public function destroy(user_expertise $user_expertise)
    {
        //
    }
}
