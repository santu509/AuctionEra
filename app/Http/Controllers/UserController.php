<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Models\Address;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('user.buyer.register');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        // Validate user registration data
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone'         => ['nullable', 'string', 'max:10'],
            'password'      => ['required', 'string', 'min:8', 'confirmed'],
            'is_seller'     => ['required', 'boolean'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        // Default image path
        $imagePath = null;

        // Check profile image upload
        if ($request->hasFile('profile_image')) {

            $image = $request->file('profile_image');

            // Generate unique image name
            $imageName = time() . '_' . uniqid() . '.' .
                $image->getClientOriginalExtension();

            // Define upload directory
            $uploadPath = public_path('uploads/profiles');

            // Create directory if it does not exist
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Move image to public/uploads/profiles
            $image->move($uploadPath, $imageName);

            // Store complete relative path in database
            $imagePath = 'uploads/profiles/' . $imageName;
        }

        // Create new user
        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'password'      => Hash::make($request->password),
            'role'          => 'buyer',
            // 'is_seller'   => $request->is_seller,
            'profile_image' => $imagePath,
            'status'        => 1,
        ]);

        // Automatically login registered user
        Auth::login($user);

        // Redirect to user home page
        return redirect()
            ->route('UserHome')
            ->with('success', 'Welcome to AuctionEra! Your account has been created successfully.');
    }

    /**
     * Show the login view.
     */
    public function login()
    {
        return view('user.buyer.login');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Handle user authentication, status check, and role-based redirection.
     */
    public function loginuser(Request $request): RedirectResponse
    {

        $credentials = $request->validate([
            'email'     => ['required', 'email'],
            'password'  => ['required'],
            'role_type' => ['required', 'string', 'in:user,admin']
        ]);


        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {

            $user = Auth::user();

            // ==========================================
            // 3. Form Role vs Database Role Check
            // ==========================================

            if ($credentials['role_type'] === 'admin' && $user->role !== 'admin') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('userlogin')->with('error', 'You are not authorized to login as an Admin.');
            }


            if ($credentials['role_type'] === 'user' && $user->role === 'admin') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('userlogin')->with('error', 'Admins must use the Admin login portal.');
            }


            // ==========================================
            // 4. Status Check: Is the user account inactive/blocked?
            // ==========================================
            if ($user->status == 0) {
                // Immediately log them out and invalidate the session
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                // Redirect back to login with a SweetAlert-friendly error message
                return redirect()->route('userlogin')->with('error', 'Your account is inactive or blocked. Please contact the admin.');
            }

            // 5. Regenerate session for active users to prevent fixation attacks
            $request->session()->regenerate();

            // 6. Role-based Redirection
            if ($user->role === 'admin') {
                return redirect('/admin/dashboard');
            } elseif ($user->role === 'seller') {
                return redirect()->route('SellerHome')->with('success', 'Welcome back, Seller!');
            } else {
                return redirect()->route('UserHome')->with('success', 'Logged in successfully!');
            }
        }

        // 7. If authentication fails, redirect back with error
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email', 'role_type');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('UserHome')->with('success', 'You have been logged out successfully.');
    }




    /**
     * Show User (Buyer/Seller) Profile Page
     */
    public function profile()
    {

        /** @var \App\Models\User $user */

        // Retrieve the authenticated user's details along with their address
        $user = Auth::user()->load('address');


        return view('user.profile', compact('user'));
    }

    /**
     * Update User Profile Details, Security, and Address
     */
    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Validate the incoming profile and address data
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'phone'         => ['nullable', 'string', 'max:15'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],

            'address'       => ['nullable', 'string', 'max:500'],
            'state'         => ['nullable', 'string', 'max:100'],
            'zip_code'      => ['nullable', 'string', 'max:20'],
        ]);

        // 2. Handle Password Update (Only if the user tries to change it)
        if ($request->filled('password')) {
            $request->validate([
                // If they want a new password, current password is required for security
                'current_password' => ['required', 'current_password'],
                'password'         => ['required', 'min:8', 'confirmed'],
            ]);

            // Hash and save the new password
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        $imagePath = $user->profile_image;

        // 3. Handle Profile Image Upload
        if ($request->hasFile('profile_image')) {

            // Delete the previous profile image if it exists in the storage directory
            if (
                $user->profile_image &&
                File::exists(public_path('uploads/profiles/' . $user->profile_image))
            ) {
                File::delete(public_path('uploads/profiles/' . $user->profile_image));
            }

            // Upload the new profile image with a unique name
            $image = $request->file('profile_image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/profiles'), $imageName);

            $imagePath = $imageName;
        }

        // 4. Update User Table (Name, Phone, and Profile Image)
        $user->update([
            'name'          => $request->name,
            'phone'         => $request->phone,
            'profile_image' => $imagePath,
        ]);

        // 5. Update or Create the User's Shipping Address
        Address::updateOrCreate(
            ['user_id' => $user->id],
            [
                'address'  => $request->address,
                'state'    => $request->state,
                'zip_code' => $request->zip_code,
            ]
        );

        // 6. Redirect Back with a Success Message
        return back()->with('success', 'Profile and Security details updated successfully!');
    }
}
