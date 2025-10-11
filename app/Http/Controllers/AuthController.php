<?php

namespace App\Http\Controllers; //Controllers handle the logic for requests.

use Illuminate\Http\Request; //Request class to handle HTTP requests. (access form data with it.)
use Illuminate\Support\Facades\Auth; //handle the authentication
use Illuminate\Support\Facades\Hash; //enctrypt the password
use App\Models\User; //the model intrect the database

class AuthController extends Controller
{
    
    public function showLogin() // show login page
    {
        return view('login'); //return login view
    }

    
    public function showAccount() // show register page
    {
        return view('account'); // return register view
    }

  
    public function account(Request $request) // handle the account form submit
    {
        
        $request->validate([ // form input 
            'name' => 'required',                          //important
            'email' => 'required|email|unique:users',      //email format and unique
            'password' => 'required|min:5|confirmed',      //minimum 5 character and conforme
        ]);

       
        User::create([     //user create new user
            'name' => $request->name,   
            'email' => $request->email,
            'password' => Hash::make($request->password), //password hash
        ]);


        return redirect('/login')->with('success', 'Account created successfully! Please log in.'); // new user registered after login login page and success message 
    }

    
    public function login(Request $request)  // login form submit
    {
        // input validation for login form
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // check the user table for the user  
        if (Auth::attempt($credentials)) {  // login the user_ it user and password match
            $request->session()->regenerate();  // who is logged in
            return redirect('/dashboard'); // log in successful redirect to dashbord
        }

        
        return back()->with('error', 'Invalid email or password.'); // wrong password and email back to login page with error message
    }

    // show the dashbord
    public function dashboard() 
    {
        return view('dashboard');
    }

    // current user logout the dashboard
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();   // clear the session
        $request->session()->regenerateToken(); 

        return redirect('/login'); //return to login page
    }
}
