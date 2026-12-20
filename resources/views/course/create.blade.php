<x-layouts.app title="Create Course">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-4 text-2xl font-semibold text-gray-900">Create Course</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <form action="{{ route('courses.store') }}" method="POST">
                @csrf

                <x-courses.form :course="new \App\Models\Course(['is_active' => true])" />

                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <button type="submit"
                            class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        Create Course
                    </button>
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>