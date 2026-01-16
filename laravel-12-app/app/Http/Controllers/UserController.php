<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    function getUser(){ 
        // return "Ali Asgar";
        return view('user');
        }

    function aboutUser(){return "Hello This is Khalid";}
    function getUserName($name){return "Hello This is ". $name;}
    function adminlogin(){
        return view('admin.login');
    }
}
