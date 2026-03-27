<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class UserController extends Controller
{

public function index(){
    return view('userform');
}
public function indexHome(){
    return view('home');
}
public function indexAbout(){
    return view('about');
}
    //
  public function adduser(Request $request){ 
  

    $validated = $request->validate([
        'email' => 'required|email|unique:users,email|min:3|max:100',
        'name' => 'required|string|max:50',
        'password' => 'required|string|min:8|confirmed',
        'country' => 'required|string|in:usa,canada,uk,australia,india,germany,france',
        'phone' => 'nullable|string|max:20',
        'date_of_birth' => 'nullable|date|before:today',
        'gender' => 'nullable|string|in:male,female,other',
        'terms' => 'accepted',
    ], [
        'email.required' => 'Email is required',
        'email.email' => 'Email must be a valid email',
        'email.unique' => 'Email already exists',
        'name.required' => 'Name is required',
        'name.max' => 'Name must be at most 50 characters',
        'password.required' => 'Password is required',
        'password.min' => 'Password must be at least 8 characters',
        'password.confirmed' => 'Password confirmation does not match',
        'country.required' => 'Country is required',
        'country.in' => 'Please select a valid country',
        'terms.accepted' => 'You must accept the Terms and Conditions to register.',
    ]);

    $user = User::create([
        'email' => $validated['email'],
        'name' => $validated['name'],
        'password' => bcrypt($validated['password']),
        'country' => $validated['country'],
        'phone' => $validated['phone'] ?? null,
        'date_of_birth' => $validated['date_of_birth'] ?? null,
        'gender' => $validated['gender'] ?? null,
    ]);

    return redirect()->route('home')->with('success', 'Account created successfully. You can now log in.');
}
}   
