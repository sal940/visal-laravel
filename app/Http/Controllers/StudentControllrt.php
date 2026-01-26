<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class StudentController extends Controller
{
    public function index()
    {
       $students = [
        ['name' => "Nin Sokvisal", 'age' => 20, 'major' => 'Business information system'],
        ['name' => "John Doe", 'age' => 22, 'major' => 'Mathematics'],
        ['name' => "Jane Smith", 'age' => 21, 'major' => 'Physics'],
       ];
       return view('students.index', compact('students'));
    }
}