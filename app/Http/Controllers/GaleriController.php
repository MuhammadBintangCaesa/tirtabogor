<?php

namespace App\Http\Controllers;
use App\Gambar;

class GaleriController extends Controller
{
    
  public function __construct()
  {
      // $this->middleware('auth');
  }

  
  public function galeri()
  {
    $gambar = Gambar::get();
    return view('user/galeri', ['gallery' => $gambar]);
 
  }


}
