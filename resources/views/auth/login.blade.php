@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 via-red-50 to-pink-50 py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden animate-gradient" style="background-size: 400% 400%;">
        
        <!-- Decorative Elements -->
        <div class="decorative absolute top-20 left-20 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-float"></div>
        <div class="decorative absolute top-40 right-20 w-72 h-72 bg-red-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-float" style="animation-delay: 2s;"></div>
        <div class="decorative absolute -bottom-8 left-40 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-float" style="animation-delay: 4s;"></div>

        <!-- WhatsApp Floating Button -->
        <div class="decorative fixed bottom-8 right-8 z-50 group animate-fade-in-up" style="animation-delay: 1s;">
            <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20bertanya%20tentang%20aplikasi%20MIENER" 
               target="_blank"
               class="relative flex items-center gap-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-4 rounded-full shadow-2xl shadow-green-500/50 hover:shadow-green-500/70 hover:scale-110 active:scale-95 transition-all duration-300 animate-bounce-slow touch-manipulation">
                
                <span class="absolute -top-1 -right-1 flex h-4 w-4">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-4 w-4 bg-green-500"></span>
                </span>
                
                <svg class="w-7 h-7 animate-wiggle" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/>
                </svg>
                
                <span class="hidden lg:block text-sm font-bold whitespace-nowrap">
                    Hubungi Kami
                </span>
            </a>
        </div>

        <!-- Login Card -->
        <div class="max-w-md w-full space-y-8 relative z-10" x-data="loginForm()">

            <div class="bg-white/80 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-indigo-500/20 p-10 border border-white/20 animate-scale-in">

                <!-- Logo -->
                <div class="text-center mb-8">

                    <div class="relative inline-block mb-6">
                        <img src="{{ asset('images/logo miener.jpeg') }}"
                             alt="{{ config('app.name') }} Logo"
                             class="w-40 h-40 mx-auto"
                             loading="lazy">
                    </div>

                    <h2 class="text-4xl font-black bg-gradient-to-r from-indigo-600 via-red-600 to-pink-600 bg-clip-text text-transparent mb-3">
                        MIENER
                    </h2>

                    <p class="text-slate-600 font-semibold text-lg">
                        Selamat Datang
                    </p>

                    <p class="text-slate-500 text-sm mt-2">
                        Masuk untuk mengakses sistem
                    </p>
                </div>

                <!-- FORM -->
                <form class="space-y-6" action="{{ route('login') }}" method="POST">

                    @csrf

                    <!-- EMAIL -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">
                            Email
                        </label>

                        <input id="email"
                               name="email"
                               type="email"
                               required
                               x-model="email"
                               value="{{ old('email') }}"
                               class="w-full px-5 py-4 border-2 border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500"
                               placeholder="nama@email.com">
                    </div>

                    <!-- PASSWORD -->
                    <div x-data="{ showPassword: false }">

                        <label class="block text-sm font-bold text-slate-700 mb-2">
                            Password
                        </label>

                        <div class="relative">

                            <input id="password"
                                   name="password"
                                   :type="showPassword ? 'text' : 'password'"
                                   required
                                   x-model="password"
                                   class="w-full px-5 py-4 border-2 border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500"
                                   placeholder="••••••••">

                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center">

                                <span class="material-icons text-slate-400"
                                      x-text="showPassword ? 'visibility_off' : 'visibility'">
                                </span>

                            </button>
                        </div>
                    </div>

                    <!-- ERROR -->
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- BUTTON -->
                    <button type="submit"
                            class="w-full py-4 rounded-2xl text-white font-bold bg-gradient-to-r from-indigo-500 via-red-600 to-pink-500 hover:scale-105 transition-all duration-300">

                        Masuk Sekarang

                    </button>

                    <!-- DEMO USERS -->
                    <div class="bg-gradient-to-r from-indigo-50 to-red-50 rounded-2xl p-6 border-2 border-indigo-100 mt-6">

                        <div class="flex items-center gap-2 mb-4">
                            <span class="material-icons text-indigo-600">
                                info
                            </span>

                            <p class="text-sm font-bold text-indigo-900">
                                Demo Users - Klik untuk Auto Fill
                            </p>
                        </div>

                        <div class="space-y-3">

                            <!-- OWNER -->
                            <button type="button"
                                    @click.prevent="fillForm('owner@demo', 'demo123')"
                                    class="w-full bg-white rounded-xl p-3 border border-indigo-100 hover:border-indigo-300 hover:scale-105 transition-all duration-300">

                                <div class="flex items-center justify-between">

                                    <div class="text-left">
                                        <p class="font-bold text-slate-800 text-sm">
                                            Owner
                                        </p>

                                        <p class="text-slate-600 text-xs mt-1">
                                            owner@demo / demo123
                                        </p>
                                    </div>

                                    <span class="material-icons text-slate-400">
                                        arrow_forward
                                    </span>

                                </div>
                            </button>

                            <!-- CUSTOMER -->
                            <button type="button"
                                    @click.prevent="fillForm('customer@demo', 'demo123')"
                                    class="w-full bg-white rounded-xl p-3 border border-green-100 hover:border-green-300 hover:scale-105 transition-all duration-300">

                                <div class="flex items-center justify-between">

                                    <div class="text-left">
                                        <p class="font-bold text-slate-800 text-sm">
                                            Customer
                                        </p>

                                        <p class="text-slate-600 text-xs mt-1">
                                            customer@demo / demo123
                                        </p>
                                    </div>

                                    <span class="material-icons text-slate-400">
                                        arrow_forward
                                    </span>

                                </div>
                            </button>

                        </div>
                    </div>
                </form>

                <!-- FOOTER -->
                <div class="mt-8 text-center">
                    <p class="text-xs text-slate-500 font-medium">
                        © {{ date('Y') }} MIENER. All rights reserved.
                    </p>
                </div>

            </div>
        </div>
    </div>

    <script>
        function loginForm() {
            return {
                email: '{{ old('email') }}',
                password: '',

                fillForm(emailValue, passwordValue) {
                    this.email = emailValue;
                    this.password = passwordValue;
                }
            }
        }
    </script>
@endsection