<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EmployeeProjectController extends Controller
{
    /**
     * Se si tenta di accedere a /employee-project, reindirizza alla lista dei progetti.
     * (Risolve l'errore BadMethodCallException se l'indice non esiste nelle rotte)
     */
    public function index()
    {
        return redirect()->route('projects.index');
    }

    /**
     * Store a newly created relationship in storage.
     */
    public function store(Request $request)
    {
        // TASK 12 — Regole di validazione per l'associazione dipendente-progetto
        $input = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'project_id'  => 'required|exists:projects,id',
            'hours'       => 'nullable|integer|min:0',
        ]);

        try {
            $employee = Employee::findOrFail($request->employee_id);
            $project = Project::findOrFail($request->project_id);
            $hours = $request->input('hours', 0);

            // Associa il dipendente al progetto inserendo i dati nella tabella pivot
            $employee->projects()->attach($project->id, [
                'hours' => $hours,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            // TASK 14 — Risposta JSON in store() se la richiesta è AJAX
            if ($request->ajax()) {
                // Costruisce il nome completo rimuovendo spazi doppi se middle_name è vuoto
                $fullName = trim($employee->first_name . ' ' . $employee->middle_name . ' ' . $employee->last_name);
                $fullName = preg_replace('/\s+/', ' ', $fullName); 

                return response()->json([
                    'success' => true,
                    'message' => 'Workson creato con successo!',
                    'data'    => [
                        'employee_name' => $fullName,
                        'project_name'  => $project->name,
                        'hours'         => (string)$hours, // Cast in stringa richiesto dai test
                        'created_at'    => Carbon::now()->format('d/m/Y'),
                        'updated_at'    => Carbon::now()->format('d/m/Y')
                    ]
                ], 200);
            }

            return redirect()->back()->with('success', 'Associazione creata con successo!');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Errore durante il salvataggio dei dati.');
        }
    }

    /**
     * Remove the specified relationship from storage.
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'project_id'  => 'required|exists:projects,id',
        ]);

        try {
            $employee = Employee::findOrFail($request->employee_id);
            $employee->projects()->detach($request->project_id);

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Associazione rimossa con successo.']);
            }

            return redirect()->back()->with('success', 'Associazione rimossa con successo.');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Errore durante la rimozione dell\'associazione.');
        }
    }
}