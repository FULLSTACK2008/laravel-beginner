<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class Inter extends Controller
{

    public function CreateForm()
    {
        return view('form', ['students' => Student::all()]);
    }

    public function showAddForm()
    {
        return view('add');
    }

    public function getAllStudents()
    {
        return view('student', ['students' => Student::all()]);
    }

    public function ShowStudents(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'dob' => 'required|date',
        ], [
            'first_name.required' => 'Please enter the first name.',
            'last_name.required' => 'Please enter the last name.',
            'dob.required' => 'Please select the date of birth.',
            'dob.date' => 'Please enter a valid date.',
        ]);

        Student::create($validated);
        return redirect('/')->with('success', 'Student added successfully.');
    }

    public function getIndexStudent(int $id)
    {
        return  view('update', [
            'student' => Student::find($id),
            'id' => $id,
        ]);
    }

    public function UpdateStudent(Request $request, int $id)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'dob' => 'required|date',
        ], [
            'first_name.required' => 'Please enter the first name.',
            'last_name.required' => 'Please enter the last name.',
            'dob.required' => 'Please select the date of birth.',
            'dob.date' => 'Please enter a valid date.',
        ]);

        Student::findOrFail($id)->update($validated);
        return redirect('/')->with('success', 'Student updated successfully.');
    }

    public function DeleteStudent(int $id)
    {
        Student::find($id)->delete();
        return redirect('/');
    }

    public function RegisterStudent()
    {
        return view('register');
    }

    public function LoginStudent(Request $request)
    {
        return view('login');
    }

    public function logoutStudent(Request $request): RedirectResponse{
    Auth::logout();

    $request->session()->invalidate();

    return redirect('/');
    }
}
