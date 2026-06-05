<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::select('id', 'name')->get();
        $projects = Project::with('department')->paginate(10);

        return view('projects.index', compact('projects', 'departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::select('id', 'name')->get();

        return view('projects.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // TASK 4 — Regole di validazione per i tre campi
        $input = $request->validate([
            'name'          => 'required|string|min:3|max:255', // [cite: 58]
            'site_name'     => 'nullable|string|min:2|max:255', // [cite: 58]
            'department_id' => 'required|exists:departments,id', // [cite: 58]
        ]); // [cite: 57]

        try {
            // TASK 5 — Crea un nuovo Project nel database usando i dati di $input.
            $project = Project::create($input); // [cite: 64]

            // TASK 13 — Completa l'inserimento via AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true, // [cite: 138]
                    'message' => 'Project creato con successo!', // [cite: 139]
                    'data'    => [
                        'id'          => $project->id, // [cite: 140, 141]
                        'site_name'   => $project->site_name, // [cite: 142]
                        'department'  => $project->department ? $project->department->name : '', // [cite: 142]
                        'created_at'  => Carbon::now()->format('d/m/Y'), // [cite: 142]
                        'updated_at'  => Carbon::now()->format('d/m/Y') // [cite: 142]
                    ]
                ], 200); // [cite: 145]
            }

            return redirect(route('projects.index'))->with('success', 'Project creato con successo!');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Errore durante il salvataggio dei dati.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $departments = Department::select('id', 'name')->get();

        return view('projects.edit', compact('departments', 'project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        // TASK 6 — Stesse regole di validazione del metodo store()
        $input = $request->validate([
            'name'          => 'required|string|min:3|max:255', // [cite: 58]
            'site_name'     => 'nullable|string|min:2|max:255', // [cite: 58]
            'department_id' => 'required|exists:departments,id', // [cite: 58]
        ]); // [cite: 57, 69]

        try {
            // TASK 6 (cont.) — Aggiorna il progetto $project con i dati di $input.
            $project->update($input); // [cite: 71]

            return redirect(route('projects.index'))->with('success', 'Project aggiornato con successo!');

        } catch (\Exception $e) {
            return back()->with('error', 'Errore durante il salvataggio dei dati.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        try {
            // TASK 7 — Elimina il progetto $project dal database.
            $project->delete(); // [cite: 77]

            if (request()->ajax()) {
                return response()->json(['message' => 'Project eliminato con successo.']);
            }

            return redirect(route('projects.index'))->with('success', 'Project eliminato con successo.');
            
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json(['message' => 'Errore durante l\'eliminazione.'], 500);
            }
            return back()->with('error', 'Errore durante l\'eliminazione del projet.');
        }
    }
}