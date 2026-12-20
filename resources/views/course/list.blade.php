<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse, search and manage the courses you teach.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Create Course
        </a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..."
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-sm">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 font-medium">ID</th>
                        <th class="whitespace-nowrap px-4 py-3 font-medium">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 font-medium">Duration</th>
                        <th class="whitespace-nowrap px-4 py-3 font-medium">Fee</th>
                        <th class="whitespace-nowrap px-4 py-3 font-medium">Difficulty</th>
                        <th class="whitespace-nowrap px-4 py-3 font-medium">Active</th>
                        <th class="whitespace-nowrap px-4 py-3 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3 text-gray-500">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const csrfToken = "{{ csrf_token() }}";
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        // Stops names like <script> from running as code
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        // Build one table row (same columns and classes as the Blade table above)
        function buildTableRow(course) {
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            const active = Number(course.is_active) ? 'Yes' : 'No';

            return `
            <tr class="hover:bg-gray-50">
                <td class="whitespace-nowrap px-4 py-3 text-gray-500">${course.id}</td>
                <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                <td class="whitespace-nowrap px-4 py-3">${course.duration} weeks</td>
                <td class="whitespace-nowrap px-4 py-3">${fee}</td>
                <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.difficulty)}</td>
                <td class="whitespace-nowrap px-4 py-3">${active}</td>
                <td class="whitespace-nowrap px-4 py-3">
                    <div class="flex items-center gap-3">
                        <a href="/courses/${course.id}"
                           class="font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                        <a href="/courses/${course.id}/edit"
                           class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit"
                                    class="cursor-pointer rounded-md bg-red-600 px-3 py-1 text-xs font-medium text-white hover:bg-red-700">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>`;
        }

        async function searchCourses(search) {
            // Cancel the previous request if it is still running
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal
                });

                // fetch does NOT fail on 404/500, so we check ourselves
                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML =
                        '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                // We cancelled it on purpose, so ignore
                if (error.name === 'AbortError') {
                    return;
                }
                courseResults.innerHTML =
                    '<tr><td colspan="7" class="px-4 py-6 text-center text-red-600">Something went wrong. Please try again.</td></tr>';
            }
        }

        // Debounce: wait 300ms after the user stops typing
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });
    </script>
</x-layouts.app>