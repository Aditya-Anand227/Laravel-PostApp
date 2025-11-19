<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{

    public function index(){
        $title='Welcome to laravel practice';

        
    //  return view('pages.index', compact('title'));
     return view('pages.index')-> with('title', $title);
    }

  public function hello(){
    return view('pages.hello');
  }
  
  public function about(){
    return view('pages.about');
  }


  public function services(){
    $data= array(
      'title'=>'Our Services',
      'content'=> 'This is our services page, explore',
      'services'=>['Travel','Wellness','Yoga']
    );

    return view('pages.services')-> with($data);
  }

  
}
