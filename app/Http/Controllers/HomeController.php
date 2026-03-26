<?php
namespace App\Http\Controllers;
?>

<?php



use Illuminate\Http\Request;

class HomeController extends Controller
{
  
public function index(){
    
    // dd('hi');
    return view('register');
}
public function open(){
    dd('document');
}

}
?>