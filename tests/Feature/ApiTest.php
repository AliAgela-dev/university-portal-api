<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * End-to-end tests for the JSON REST API.
 *
 * Runs against an in-memory SQLite database (see phpunit.xml). Exercises the
 * full stack: route -> api controller -> service -> query builder -> DTO ->
 * JSON. Uses Laravel's JSON test helpers (getJson/postJson/...).
 */
class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_api_root_lists_resources(): void
    {
        $this->getJson('/api')
            ->assertOk()
            ->assertJsonStructure(['name', 'version', 'resources' => ['departments', 'students', 'courses', 'professors', 'enrollments']]);
    }

    public function test_departments_index_returns_json_collection(): void
    {
        $this->getJson('/api/departments')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'name']]])
            ->assertJsonCount(12, 'data');
    }

    public function test_department_crud_cycle(): void
    {
        // Create
        $created = $this->postJson('/api/departments', ['name' => 'Philosophy'])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Philosophy');

        $id = $created->json('data.id');

        // Read one
        $this->getJson("/api/departments/{$id}")
            ->assertOk()
            ->assertJsonPath('data.id', $id);

        // Update
        $this->putJson("/api/departments/{$id}", ['name' => 'Philosophy and Ethics'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Philosophy and Ethics');

        // Delete
        $this->deleteJson("/api/departments/{$id}")->assertOk();
        $this->getJson("/api/departments/{$id}")->assertNotFound();
    }

    public function test_validation_errors_return_422(): void
    {
        $this->postJson('/api/departments', ['name' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors('name');
    }

    public function test_missing_record_returns_404(): void
    {
        $this->getJson('/api/departments/999999')->assertNotFound();
    }

    public function test_student_is_created_with_nested_department(): void
    {
        $departmentId = DB::table('departments')->value('id');

        $this->postJson('/api/students', [
            'name' => 'Test Student',
            'email' => 'api.student@uni.edu',
            'student_number' => 'S9999',
            'department_id' => $departmentId,
        ])
            ->assertCreated()
            ->assertJsonPath('data.email', 'api.student@uni.edu')
            ->assertJsonPath('data.department.id', $departmentId);
    }

    public function test_duplicate_student_email_is_rejected(): void
    {
        $payload = ['name' => 'A', 'email' => 'dupe@uni.edu'];

        $this->postJson('/api/students', $payload)->assertCreated();
        $this->postJson('/api/students', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }

    public function test_enrollment_links_student_and_course(): void
    {
        $studentId = DB::table('students')->value('id');
        $courseId = DB::table('courses')->value('id');

        $this->postJson('/api/enrollments', [
            'student_id' => $studentId,
            'course_id' => $courseId,
            'grade' => 'A',
        ])
            ->assertCreated()
            ->assertJsonPath('data.grade', 'A')
            ->assertJsonPath('data.student.id', $studentId)
            ->assertJsonPath('data.course.id', $courseId);
    }

    public function test_enrollment_rejects_unknown_course(): void
    {
        $studentId = DB::table('students')->value('id');

        $this->postJson('/api/enrollments', [
            'student_id' => $studentId,
            'course_id' => 999999,
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('course_id');
    }
}
