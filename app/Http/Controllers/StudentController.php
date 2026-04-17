<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    private function students()
    {
        return [
            ['id' => 1, 'name' => 'Ali Khan', 'email' => 'ali@gmail.com', 'department' => 'BSCS'],
            ['id' => 2, 'name' => 'Sara Ahmed', 'email' => 'sara@gmail.com', 'department' => 'BBA'],
            ['id' => 3, 'name' => 'Usman Ali', 'email' => 'usman@gmail.com', 'department' => 'BSSE'],
        ];
    }

    public function home()
    {
        return view('home');
    }

    public function index()
    {
        return view('students.index', [
            'students' => $this->students()
        ]);
    }

    public function show($id)
    {
        $student = collect($this->students())->firstWhere('id', $id);

        if (!$student) {
            abort(404);
        }

        return view('students.show', compact('student'));
    }
}