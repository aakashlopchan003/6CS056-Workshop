<x-layouts.app title="Login">
    <div class="flex min-h-[60vh] items-center justify-center">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h1 class="mb-6 text-2xl font-semibold text-gray-900">Login</h1>

            <form method="POST" action="{{ url('/login') }}">
                @csrf

                <x-form-input name="email" label="Email" type="email" />

                <x-form-input name="password" label="Password" type="password" />

                <button type="submit"
                        class="mt-2 inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Login
                </button>
            </form>

            <p class="mt-4 text-center text-sm text-gray-600">
                No account?
                <a href="{{ url('/register') }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Register here</a>
            </p>
        </div>
    </div>
</x-layouts.app>