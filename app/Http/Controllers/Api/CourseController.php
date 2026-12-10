<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;

class CourseController extends Controller
{
    /**
     * GET /api/courses - list all courses (200 OK).
     */
    public function index()
    {
        return CourseResource::collection(Course::all());
    }

    /**
     * POST /api/courses - create a course (201 Created).
     */
    public function store(StoreCourseRequest $request)
    {
        $course = Course::create($request->validated());

        return (new CourseResource($course))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * GET /api/courses/{id} - show one course (200 OK).
     */
    public function show(Course $course)
    {
        return new CourseResource($course);
    }

    /**
     * PUT/PATCH /api/courses/{id} - update a course (200 OK).
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $course->update($request->validated());

        return new CourseResource($course->fresh());
    }

    /**
     * DELETE /api/courses/{id} - delete a course (204 No Content).
     */
    public function destroy(Course $course): JsonResponse
    {
        $course->delete();

        return response()->json(null, 204);
    }
}