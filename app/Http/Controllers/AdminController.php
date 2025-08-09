<?php
 
namespace App\Http\Controllers;
 
use App\Models\Review;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
 
class AdminController extends Controller
{
    public function profilepage()
    {
        return view('profile');
    }

    public function index()
    {

        //fetch all reviews
        $reviews = Review::with('user')->orderBy('created_at', 'DESC')->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function updateProfile(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
        ]);

        // Find the authenticated admin user
        $admin = Auth::user();

        // Update the user's name and email
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->save();

        // Redirect back with success message
        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}