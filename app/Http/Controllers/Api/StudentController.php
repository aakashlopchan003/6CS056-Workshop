<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\JsonResponse;

class StudentController extends Controller
{
    /**
     * GET /api/students - list all students (200 OK).
     */
    public function index()
    {
        return StudentResource::collection(Student::all());
    }

    /**
     * POST /api/students - create a student (201 Created).
     */
    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());

        return (new StudentResource($student))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * GET /api/students/{id} - show one student (200 OK).
     */
    public function show(Student $student)
    {
        return new StudentResource($student);
    }

    /**
     * PUT/PATCH /api/students/{id} - update a student (200 OK).
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());

        return new StudentResource($student->fresh());
    }

    /**
     * DELETE /api/students/{id} - delete a student (204 No Content).
     */
    public function destroy(Student $student): JsonResponse
    {
        $student->delete();

        return response()->json(null, 204);
    }
}