<?php
 
namespace App\Http\Controllers;
 
use App\Models\Place;
use Illuminate\Http\Request;
 
class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
 
    public function index()
    {
        $places = Place::orderBy('created_at', 'DESC')->get();
        return view('home', ['places' => $places]);
    }
    
 
    public function adminHome()
    {
        return view('dashboard');
    }
}