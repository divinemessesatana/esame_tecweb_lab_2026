<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::with('department')->paginate(10);
        return view('employees.index', compact('employees'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        try {
            // Rimuove prima le associazioni pivot per evitare violazioni di chiavi esterne
            $employee->projects()->detach();
            $employee->delete();

            if (request()->ajax()) {
                return response()->json(['success' => true, 'message' => 'Dipendente eliminato con successo.']);
            }

            return redirect()->route('employees.index')->with('success', 'Dipendente eliminato con successo.');
            
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Errore durante l\'eliminazione.'], 500);
            }
            return back()->with('error', 'Errore durante l\'eliminazione del dipendente.');
        }
    }
}