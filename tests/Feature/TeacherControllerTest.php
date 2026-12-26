<?php

namespace Tests\Feature;

use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_teachers(): void
    {
        Teacher::create(['full_name' => 'Sokha Teacher', 'gender' => 'Male', 'tel' => '012345678']);

        $response = $this->get(route('teachers.index'));

        $response->assertOk();
        $response->assertSee('Sokha Teacher');
    }

    public function test_valid_teacher_submission_creates_a_teacher(): void
    {
        $response = $this->post(route('teachers.store'), [
            'full_name' => 'Dara Teacher',
            'gender' => 'Female',
            'tel' => '012345679',
        ]);

        $response->assertRedirectToRoute('teachers.index');
        $response->assertSessionHas('success', 'Teacher added.');
        $this->assertDatabaseHas('tbl_teacher', [
            'full_name' => 'Dara Teacher',
            'gender' => 'Female',
            'tel' => '012345679',
        ]);
    }

    public function test_new_teacher_uses_the_lowest_missing_id(): void
    {
        $firstTeacher = new Teacher(['full_name' => 'First Teacher', 'gender' => 'Male', 'tel' => '012345678']);
        $firstTeacher->id = 1;
        $firstTeacher->save();

        $thirdTeacher = new Teacher(['full_name' => 'Third Teacher', 'gender' => 'Female', 'tel' => '012345679']);
        $thirdTeacher->id = 3;
        $thirdTeacher->save();

        $response = $this->post(route('teachers.store'), [
            'full_name' => 'Second Teacher',
            'gender' => 'Male',
            'tel' => '012345680',
        ]);

        $response->assertRedirectToRoute('teachers.index');
        $this->assertDatabaseHas('tbl_teacher', [
            'id' => 2,
            'full_name' => 'Second Teacher',
        ]);
        $this->assertDatabaseHas('tbl_teacher', [
            'id' => 3,
            'full_name' => 'Third Teacher',
        ]);
    }

    public function test_teacher_details_page_displays_the_teacher(): void
    {
        $teacher = Teacher::create(['full_name' => 'Sokha Teacher', 'gender' => 'Male', 'tel' => '012345678']);

        $response = $this->get(route('teachers.show', $teacher));

        $response->assertOk();
        $response->assertSee('Sokha Teacher');
    }

    public function test_valid_teacher_update_changes_the_teacher(): void
    {
        $teacher = Teacher::create(['full_name' => 'Old Teacher Name', 'gender' => 'Male', 'tel' => '012345678']);
        $oldId = $teacher->id;

        $response = $this->put(route('teachers.update', $teacher), [
            'id' => 100,
            'full_name' => 'Updated Teacher Name',
            'gender' => 'Female',
            'tel' => '012345679',
        ]);

        $response->assertRedirectToRoute('teachers.index');
        $response->assertSessionHas('success', 'Teacher updated.');
        $this->assertDatabaseHas('tbl_teacher', [
            'id' => 100,
            'full_name' => 'Updated Teacher Name',
            'gender' => 'Female',
            'tel' => '012345679',
        ]);
        $this->assertDatabaseMissing('tbl_teacher', ['id' => $oldId]);
    }

    public function test_teacher_update_rejects_an_id_already_used_by_another_teacher(): void
    {
        $teacher = Teacher::create(['full_name' => 'Teacher One', 'gender' => 'Male', 'tel' => '012345678']);
        $anotherTeacher = Teacher::create(['full_name' => 'Teacher Two', 'gender' => 'Female', 'tel' => '012345679']);

        $response = $this->put(route('teachers.update', $teacher), [
            'id' => $anotherTeacher->id,
            'full_name' => 'Teacher One',
            'gender' => 'Male',
            'tel' => '012345678',
        ]);

        $response->assertRedirectBackWithErrors([
            'id' => 'The id has already been taken.',
        ]);
        $this->assertDatabaseHas('tbl_teacher', [
            'id' => $teacher->id,
            'full_name' => 'Teacher One',
        ]);
    }

    public function test_teacher_edit_form_displays_the_current_id_as_editable(): void
    {
        $teacher = Teacher::create(['full_name' => 'Sokha Teacher', 'gender' => 'Male', 'tel' => '012345678']);

        $response = $this->get(route('teachers.edit', $teacher));

        $response->assertOk();
        $response->assertSee('name="id"', false);
        $response->assertSee('value="'.$teacher->id.'"', false);
    }

    public function test_teacher_fields_are_required(): void
    {
        $response = $this->post(route('teachers.store'), []);

        $response->assertRedirectBackWithErrors([
            'full_name' => 'The full name field is required.',
            'gender' => 'The gender field is required.',
            'tel' => 'The tel field is required.',
        ]);
        $this->assertDatabaseCount('tbl_teacher', 0);
    }

    public function test_delete_page_prompts_before_removing_a_teacher(): void
    {
        $teacher = Teacher::create(['full_name' => 'Sokha Teacher', 'gender' => 'Male', 'tel' => '012345678']);

        $response = $this->get(route('teachers.delete', $teacher));

        $response->assertOk();
        $response->assertSee('Are you sure you want to delete');
        $this->assertDatabaseHas('tbl_teacher', ['id' => $teacher->id]);
    }

    public function test_teacher_delete_removes_the_teacher(): void
    {
        $teacher = Teacher::create(['full_name' => 'Sokha Teacher', 'gender' => 'Male', 'tel' => '012345678']);

        $response = $this->delete(route('teachers.destroy', $teacher));

        $response->assertRedirectToRoute('teachers.index');
        $response->assertSessionHas('success', 'Teacher deleted.');
        $this->assertDatabaseMissing('tbl_teacher', ['id' => $teacher->id]);
    }
}
