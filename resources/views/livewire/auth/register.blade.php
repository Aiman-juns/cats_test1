<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] // Use your new auth layout
#[Title('Register - C.A.T.S.')]
class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            // 'role' will default to 'user' as defined in the migration
        ]);

        event(new Registered($user));

        Auth::login($user);

        session()->regenerate();

        // New users are always regular users, send to user dashboard
        $this->redirect(route('dashboard'), navigate: true);
    }
}; ?>

<!-- Main Container with Gradient Background -->
<div class="min-h-screen bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center p-4">
    <div class="w-full max-w-4xl">
        <!-- Main Card Container -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
                
                <!-- Left Column: Brand Information -->
                <div class="hidden md:flex flex-col justify-between p-10 bg-gradient-to-b from-blue-50 to-blue-100 border-r border-gray-200">
                    <!-- Logo and App Name -->
                    <div class="flex flex-col space-y-8">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <span class="text-xl font-bold text-gray-800">C.A.T.S</span>
                        </div>
                        
                        <!-- Main Title -->
                        <div>
                            <h1 class="text-4xl font-extrabold text-gray-900 leading-tight">
                                Cybersecurity Awareness Training Simulator
                            </h1>
                            <p class="text-lg text-gray-600 mt-4 font-semibold">Train. Test. Defend.</p>
                        </div>
                        
                        <!-- Description -->
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Join thousands of professionals in strengthening their cybersecurity knowledge. Get started today and begin your journey to becoming a security-aware expert.
                        </p>
                    </div>
                    
                    <!-- Copyright -->
                    <div class="text-xs text-gray-500">
                        © 2025 C.A.T.S. All rights reserved.
                    </div>
                </div>

                <!-- Right Column: Registration Form -->
                <div class="flex flex-col justify-center p-8 md:p-10">
                    <!-- Mobile Header -->
                    <div class="md:hidden mb-8 text-center">
                        <div class="flex items-center space-x-2 justify-center mb-4">
                            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <span class="text-lg font-bold text-gray-800">C.A.T.S</span>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-800">Train. Test. Defend.</h2>
                    </div>

                    <!-- Form Title -->
                    <h2 class="text-3xl font-bold text-gray-800 mb-2 text-center md:text-left">Create Your Account</h2>
                    <p class="text-gray-600 text-sm mb-6 text-center md:text-left">Join the cybersecurity awareness revolution</p>

                    <!-- Form -->
                    <form class="flex flex-col gap-4" wire:submit="register">
                        
                        <!-- Name Field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                            <input 
                                wire:model="name" 
                                type="text" 
                                placeholder="John Doe" 
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-400 transition"
                            >
                            @error('name') 
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input 
                                wire:model="email" 
                                type="email" 
                                placeholder="you@example.com" 
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-400 transition"
                            >
                            @error('email') 
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <input 
                                    wire:model="password" 
                                    type="password" 
                                    placeholder="Create a strong password" 
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-400 transition"
                                >
                                <button type="button" class="absolute right-4 top-3 text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                            @error('password') 
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>

                        <!-- Confirm Password Field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                            <input 
                                wire:model="password_confirmation" 
                                type="password" 
                                placeholder="Confirm your password" 
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-400 transition"
                            >
                        </div>

                        <!-- Sign Up Button -->
                        <button 
                            type="submit" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition duration-200 flex items-center justify-center gap-2"
                        >
                            <span wire:loading.remove wire:target="register">Create Account</span>
                            <span wire:loading wire:target="register" class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Creating account...
                            </span>
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="flex items-center gap-4 my-6">
                        <div class="flex-1 h-px bg-gray-300"></div>
                        <span class="text-gray-500 text-sm font-medium">OR</span>
                        <div class="flex-1 h-px bg-gray-300"></div>
                    </div>

                    <!-- Google Sign Up Button -->
                    <a 
                        href="{{ route('google.redirect') }}" 
                        class="w-full flex items-center justify-center gap-3 border border-gray-300 py-3 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M21.9999 12.2273C21.9999 11.3932 21.9272 10.575 21.7863 9.77273H12.2272V14.4545H17.8045C17.5681 15.9386 16.7363 17.2182 15.4863 18.0682V20.7386H19.3272C21.0363 19.1659 21.9999 16.9205 21.9999 12.2273Z" fill="#4285F4"></path>
                            <path d="M12.2272 22C15.1181 22 17.5681 21.0455 19.3272 19.5795L15.4863 16.9091C14.5045 17.5568 13.4545 17.9318 12.2272 17.9318C9.87723 17.9318 7.86814 16.3682 7.15905 14.3409H3.20451V17.0114C4.94541 20.2114 8.3045 22 12.2272 22Z" fill="#34A853"></path>
                            <path d="M7.15919 14.3409C6.93192 13.6932 6.79103 12.9909 6.79103 12.2727C6.79103 11.5545 6.93192 10.8523 7.15919 10.2045V7.53409H3.20465C2.43647 9.00909 2 10.5955 2 12.2727C2 13.95 2.43647 15.5364 3.20465 17.0114L7.15919 14.3409Z" fill="#FBBC05"></path>
                            <path d="M12.2272 6.61364C13.7181 6.61364 15.0181 7.125 16.0318 8.08409L19.409 4.70682C17.5636 2.96591 15.1136 2 12.2272 2C8.3045 2 4.94541 3.78864 3.20451 6.98864L7.15905 9.65909C7.86814 7.63182 9.87723 6.61364 12.2272 6.61364Z" fill="#EA4335"></path>
                        </svg>
                        Sign up with Google
                    </a>

                    <!-- Login Link -->
                    <p class="text-center text-sm text-gray-600 mt-6">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="text-blue-600 font-medium hover:underline" wire:navigate>
                            Login here
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>