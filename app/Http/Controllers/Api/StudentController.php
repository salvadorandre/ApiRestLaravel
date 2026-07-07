<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function index() {
        $students = Student::all(); 

        if($students->isEmpty()) {
            return response()->json([
                'ok' => false, 
                'message'=> 'Sin registros'
            ], 404); 
        }

        return response()->json([
            'ok' => true, 
            'data' => $students
        ], 200);
    }

    public function store(Request $request) { 
        $validator = Validator::make($request->all(), [
            'name'=> 'required',
            'email'=> 'required|email|unique:students',
            'phone'=> 'required|string|max:20',
            'language'=> 'required|string|max:255',
        ]);

        if($validator->fails()) {
            return response()->json([
                'ok'=> false,
                'message'=> $validator->errors(),
            ], 400); 
        }

        $student = Student::create([
            'name' => $request->name,
            'email'=> $request->email,
            'phone'=> $request->phone,
            'language'=> $request->language,
        ]);

        if(! $student) {
            return response()->json([
                'ok'=> false,
                'message'=> 'Error al crear el estudiante',
            ], 500);
        }

        return response()->json([
            'ok'=> true,
            'message'=> 'Estudiante creado correctamente',
            'data'=> $student
        ]); 
    }

    public function show(Request $request, $id) {
        $student = Student::find($id);

        if(!$student) {
            return response()->json([
                'ok'=> false,
                'message'=> 'Estudiante no encontrado',
            ], 404);
        }
        return response()->json([
            'ok'=> true,
            'data'=> $student
        ], 200);
    }

    public function delete($id) {
        $student = Student::find($id); 

        if(!$student) {
            return response()->json([
                'ok'=> false,
                'message'=> 'Estudiante no encontrado',
            ], 404);
        }

        $student->delete();

        return response()->json([
            'ok'=> true,
            'message'=> 'Estudiante eliminado correctamente',
        ], 204);
    }

    public function update(Request $request, $id) {
        $student = Student::find($id);
        if(!$student) {
            return response()->json([
                'ok'=> false,
                'message'=> 'Estudiante no encontrado',
            ], 404);
        }
        $validator = Validator::make($request->all(), [
            'name'=> 'required',
            'email'=> 'required|email|unique:students,email,'.$id,
            'phone'=> 'required|string|max:20',
            'language'=> 'required|string|max:255',
        ]);

        if($validator->fails()) {
            return response()->json([
                'ok'=> false,
                'message'=> $validator->errors(),
            ], 400);
        }

        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->language = $request->language;

        $student->save();

        return response()->json([
            'ok'=> true,
            'message'=> 'Estudiante actualizado correctamente',
            'data'=> $student
        ], 200);

    }

    public function updatePartial(Request $request, $id) {
        $student = Student::find($id);

        if(!$student) {
            return response()->json([
                'ok'=> false,
                'message'=> 'Estudiante no encontrado',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'=> 'max:255',
            'email'=> 'email',
            'phone'=> 'max:20',
            'language'=> 'max:255',
        ]);

        if($validator->fails()) {
            return response()->json([
                'ok'=> false,
                'message'=> $validator->errors(),
            ], 400);
        }

        if($request->has('name')) {
            $student->name = $request->name;
        }
        if($request->has('email')) {
            $student->email = $request->email;
        }
        if($request->has('phone')) {
            $student->phone = $request->phone;
        }
        if($request->has('language')) {
            $student->language = $request->language;
        }

        $student->save();

        return response()->json([
            'ok'=> true,
            'message'=> 'Estudiante actualizado parcialmente correctamente',
            'data'=> $student
        ], 200);
    }


}
