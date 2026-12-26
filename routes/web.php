<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cv', function () {
    $cv = [
        'name' => 'Mounh Runsokunthea',
        'title' => 'Full Stack Developer',
        'summary' => 'Software developer focused on building clear, reliable web applications with Laravel and modern JavaScript.',
        'photo' => 'images/profile.jpg',
        'contact' => [
            'Email' => 'thea54436@gmail.com',
            'Phone' => '+855 95282905',
            'Location' => 'Phnom Penh, Cambodia',
        ],
        'experience' => [

            [
                'role' => 'Web Developer',
                'company' => 'Metfone',
                'period' => '2024 - 2026',
                'points' => [
                    'Improved application performance and accessibility.',
                    'Collaborated with designers and product stakeholders.',
                ],
            ],
        ],
        'education' => [
            [
                'degree' => 'Bachelor of Information & Communication Technology Management',
                'school' => 'Norton University',
                'period' => '2025 - present',
            ],
            [
                'degree' => 'Diploma Level (In Progress)',
                'school' => 'Australian Centre for Education (ACE)',
                'period' => '2025 - Present',
            ],
            [
                'degree' => 'English Studies',
                'school' => 'Panhasastra International School',
                'period' => '2022 - 2024',
            ],
            [
                'degree' => 'High School',
                'school' => 'SOS Herman Gmeiner School, Phnom Penh',
                'period' => '2019 - 2024',
            ],
        ],

        'Personal Information' => [
            'Date of Birth' => 'January 18, 2007',
            'Nationality' => 'Cambodian',
            'Gender' => 'Female',
        ],

        'skills' => ['Laravel', 'PHP', 'JavaScript', 'MySQL', 'REST APIs'],
        'languages' => ['Khmer', 'English'],
    ];

    return view('cv', compact('cv'));
});

// Route::get('/students', [StudentController::class, 'index'])->name('students.index');
// Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
// Route::post('/students', [StudentController::class, 'store'])->name('students.store');
// Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
// Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
// Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
Route::resource('/students', StudentController::class);
Route::get('/teachers/{teacher}/delete', [TeacherController::class, 'delete'])
    ->name('teachers.delete');
Route::resource('/teachers', TeacherController::class);
