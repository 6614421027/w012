<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\activities;

class activitiesController extends Controller
{
    //
    public function index(){
        $activities = activities::all();
        return view('activities.index',compact('activities'));
    }
}
