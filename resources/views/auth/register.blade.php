
<x-layouts.app title="Register">

    <div class="max-w-lg mx-auto my-12 px-4">

        <div
            class="bg-white"
            style="padding: 36px; border: 1px solid #E8DFD0; border-radius: 18px; box-shadow: 0 8px 30px rgba(74, 48, 37, 0.08);"
        >

            {{-- Heading --}}
            <h2 class="text-2xl font-bold text-[#4A3025] mb-2">
                Create Account
            </h2>

            <p class="text-sm text-gray-500 mb-7">
                Register to get started with Training Institute.
            </p>

            {{-- Registration Form --}}
            <form action="{{ route('register') }}" method="POST">
                @csrf

                {{-- Name --}}
                <div class="mb-5">

                    <label for="name"
                           class="block text-sm font-semibold text-[#4A3025] mb-2">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                        style="width: 100%; box-sizing: border-box; padding: 12px 14px; border: 1px solid #D8C9B8; border-radius: 9px; outline: none;"
                    >

                    @error('name')
                        <p class="text-sm text-red-600 mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Email --}}
                <div class="mb-5">

                    <label for="email"
                           class="block text-sm font-semibold text-[#4A3025] mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        style="width: 100%; box-sizing: border-box; padding: 12px 14px; border: 1px solid #D8C9B8; border-radius: 9px; outline: none;"
                    >

                    @error('email')
                        <p class="text-sm text-red-600 mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Password --}}
                <div class="mb-5">

                    <label for="password"
                           class="block text-sm font-semibold text-[#4A3025] mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        style="width: 100%; box-sizing: border-box; padding: 12px 14px; border: 1px solid #D8C9B8; border-radius: 9px; outline: none;"
                    >

                    @error('password')
                        <p class="text-sm text-red-600 mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Confirm Password --}}
                <div class="mb-6">

                    <label for="password_confirmation"
                           class="block text-sm font-semibold text-[#4A3025] mb-2">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        required
                        style="width: 100%; box-sizing: border-box; padding: 12px 14px; border: 1px solid #D8C9B8; border-radius: 9px; outline: none;"
                    >

                </div>

                {{-- Register Button --}}
                <button
                    type="submit"
                    style="display: block; width: 100%; box-sizing: border-box; min-height: 48px; padding: 13px 18px; border: none; border-radius: 9px; background-color: #F4B183; color: #4A3025; font-size: 15px; font-weight: 600; text-align: center; cursor: pointer;"
                >
                    Create Account
                </button>

            </form>

            {{-- Login Link --}}
            <div class="border-t border-[#E8DFD0] mt-7 pt-5 text-center">

                <p class="text-sm text-gray-600">
                    Already have an account?

                    <a href="{{ route('login') }}"
                       class="text-[#78845A] font-semibold hover:underline">
                        Login
                    </a>
                </p>

            </div>

        </div>

    </div>

</x-layouts.app>
