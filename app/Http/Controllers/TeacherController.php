<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index(): View
    {
        $teachers = Teacher::query()->orderBy('id')->get();

        return view('teachers.index', compact('teachers'));
    }

    public function create(): View
    {
        return view('teachers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:128'],
            'gender' => ['required', 'string', 'max:10'],
            'tel' => ['required', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($validated): void {
            $this->lockTeacherIds();

            $teacher = new Teacher($validated);
            $teacher->id = $this->nextAvailableTeacherId();
            $teacher->save();

            $this->synchronizeTeacherIdSequence();
        });

        return redirect()->route('teachers.index')->with('success', 'Teacher added.');
    }

    public function show(Teacher $teacher): View
    {
        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher): View
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function delete(Teacher $teacher): View
    {
        return view('teachers.delete', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $validated = $request->validate([
            'id' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('tbl_teacher', 'id')->ignore($teacher->id),
            ],
            'full_name' => ['required', 'string', 'max:128'],
            'gender' => ['required', 'string', 'max:10'],
            'tel' => ['required', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($teacher, $validated): void {
            $this->lockTeacherIds();

            $teacher->id = $validated['id'];
            unset($validated['id']);
            $teacher->update($validated);

            $this->synchronizeTeacherIdSequence();
        });

        return redirect()->route('teachers.index')->with('success', 'Teacher updated.');
    }

    private function nextAvailableTeacherId(): int
    {
        $nextId = 1;

        foreach (Teacher::query()->orderBy('id')->pluck('id') as $existingId) {
            $existingId = (int) $existingId;

            if ($existingId > $nextId) {
                return $nextId;
            }

            if ($existingId === $nextId) {
                $nextId++;
            }
        }

        return $nextId;
    }

    private function lockTeacherIds(): void
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('LOCK TABLE tbl_teacher IN SHARE ROW EXCLUSIVE MODE');
        }
    }

    private function synchronizeTeacherIdSequence(): void
    {
        $connection = DB::connection();

        if ($connection->getDriverName() !== 'pgsql') {
            return;
        }

        $sequence = $connection->selectOne(
            "SELECT pg_get_serial_sequence('tbl_teacher', 'id') AS sequence_name"
        );
        $sequenceName = $connection->getQueryGrammar()->wrapTable($sequence->sequence_name);
        $lastSequenceValue = $connection->selectOne("SELECT last_value FROM {$sequenceName}")->last_value;

        $connection->statement(
            "SELECT setval(
                pg_get_serial_sequence('tbl_teacher', 'id'),
                GREATEST(?, COALESCE((SELECT MAX(id) FROM tbl_teacher), 1)),
                true
            )",
            [$lastSequenceValue],
        );
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        $teacher->delete();

        return redirect()->route('teachers.index')->with('success', 'Teacher deleted.');
    }
}