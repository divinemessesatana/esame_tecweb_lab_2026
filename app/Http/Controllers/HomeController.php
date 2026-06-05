<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $chartDepEmp = $this->departmentEmployee();
        $chartGrowth = $this->employeeGrowth();
        $chartGender = $this->employeeGender();

        $chartProjDep = $this->projectsDepartment();
        $chartProjEmp = $this->projectsEmployees();
        $chartProjHours = $this->topEmployeeProjectHours();

        // ISPEZIONE DEI DATI: Rimuovere il commento qui sotto per verificare se i dati sono presenti prima del caricamento della pagina
        // dd($chartGrowth, $chartGender);

        return view('home', compact(
            'chartDepEmp', 
            'chartGrowth', 
            'chartGender', 
            'chartProjDep', 
            'chartProjEmp', 
            'chartProjHours'
        ));
    }

    /**
     * Esempio di riferimento già implementato nel progetto.
     */
    private function departmentEmployee()
    {
        return Department::withCount('employees')->get()->map(fn($d) => [
            'department' => $d->name,
            'count'      => $d->employees_count,
        ]);
    }

    /**
     * TASK - Crescita cumulativa dei dipendenti per dipartimento nel tempo.
     * Restituisce i mesi sull'asse X e l'evoluzione del conteggio dei dipendenti per i top 5 dipartimenti.
     */
    private function employeeGrowth()
    {
        // 1. Recupera tutti i dipendenti con il loro dipartimento, ordinati per data di creazione
        $employees = Employee::with('department')
            ->whereNotNull('created_at')
            ->orderBy('created_at', 'asc')
            ->get();

        if ($employees->isEmpty()) {
            return ['labels' => [], 'datasets' => []];
        }

        // 2. Estrae tutte le date uniche nel formato Mese-Anno (Asse X)
        $labels = $employees->map(fn($e) => $e->created_at->format('m-Y'))->unique()->values()->toArray();
        $monthsKeys = $employees->map(fn($e) => $e->created_at->format('Y-m'))->unique()->values()->toArray();

        // 3. Recupera i top 5 dipartimenti con il maggior numero di dipendenti
        $topDepartments = Department::withCount('employees')
            ->orderBy('employees_count', 'desc')
            ->take(5)
            ->get();

        $datasets = [];

        // 4. Calcola la crescita cumulativa per ciascun dipartimento dei top 5
        foreach ($topDepartments as $dept) {
            $cumulativeCount = 0;
            $deptData = [];

            foreach ($monthsKeys as $monthKey) {
                // Conta quanti dipendenti sono stati creati in questo mese per questo dipartimento
                $newHires = $employees->where('department_id', $dept->id)
                    ->filter(fn($e) => $e->created_at->format('Y-m') === $monthKey)
                    ->count();

                $cumulativeCount += $newHires;
                $deptData[] = $cumulativeCount;
            }

            $datasets[] = [
                'department' => $dept->name,
                'data'       => $deptData
            ];
        }

        return [
            'labels'   => $labels,
            'datasets' => $datasets
        ];
    }

    /**
     * TASK - Distribuzione dei dipendenti per genere (Maschio / Femmina).
     * Raggruppa i dipendenti in base alla colonna gender e calcola la percentuale.
     */
    private function employeeGender()
    {
        // Conta il numero di dipendenti per genere
        $genderCounts = Employee::select('gender', DB::raw('count(*) as total'))
            ->whereNotNull('gender')
            ->groupBy('gender')
            ->get();

        $totalEmployees = $genderCounts->sum('total');

        if ($totalEmployees === 0) {
            return collect();
        }

        // Restituisce i dati formattati per il Doughnut Chart di Chart.js
        return $genderCounts->map(function($g) use ($totalEmployees) {
            // Normalizzazione dei valori per corrispondere alla mappa colori del file JS ('Maschio' / 'Femmina')
            $label = $g->gender;
            if (strtolower($label) === 'm' || strtolower($label) === 'maschio') {
                $label = 'Maschio';
            } elseif (strtolower($label) === 'f' || strtolower($label) === 'femmina') {
                $label = 'Femmina';
            }

            return [
                'label'      => $label,
                'count'      => $g->total,
                'percentage' => round(($g->total / $totalEmployees) * 100, 1)
            ];
        })->values();
    }

    /**
     * TASK 8 - Progetti per dipartimento
     * Restituisce il nome del dipartimento e il numero di progetti associati (anche se 0).
     */
    private function projectsDepartment()
    {
        return Department::withCount('projects')->get()->map(fn($d) => [
            'department' => $d->name,          
            'count'      => $d->projects_count, 
        ]);
    }

    /**
     * TASK 9 - Distribuzione progetti per numero di dipendenti
     * Raggruppa i progetti per numero di dipendenti e ordina in modo crescente.
     */
    private function projectsEmployees()
    {
        return Project::withCount('employees')
            ->get()
            ->groupBy('employees_count') 
            ->map(fn($group, $count) => [
                'label' => $count . ' Employee', 
                'value' => $group->count(),      
            ])
            ->sortKeys() 
            ->values();  
    }

    /**
     * TASK 10 & 11 - Top dipendente per ore nell'ultimo anno (Historique élargi à 3 ans)
     * Calcule le meilleur employé et distribue ses heures sur l'axe temporel.
     */
    private function topEmployeeProjectHours()
    {
        $YearAgo = Carbon::now()->subYears(3)->startOfMonth(); 

        $topEmployee = Employee::withSum(['projects as total_hours' => function($q) use ($YearAgo) {
            $q->whereBetween('employee_project.created_at', [$YearAgo, Carbon::now()]); 
        }], 'employee_project.hours') 
        ->orderBy('total_hours', 'desc') 
        ->first(); 

        if (!$topEmployee) {
            return [
                'label'  => 'Nessun dato',
                'labels' => [],
                'data'   => []
            ];
        }

        $workHistory = DB::table('employee_project')
            ->where('employee_id', $topEmployee->id)
            ->whereBetween('created_at', [$YearAgo, Carbon::now()])
            ->get();

        $labels = [];
        $data = [];
        $cursor = $YearAgo->clone(); 

        while ($cursor->lte(Carbon::now())) { 
            $monthKey = $cursor->format('Y-m');   
            $monthLabel = $cursor->format('m-Y'); 

            $monthlyHours = $workHistory->filter(function($row) use ($monthKey) {
                return Carbon::parse($row->created_at)->format('Y-m') === $monthKey;
            })->sum('hours');

            if ($monthlyHours > 0) {
                $labels[] = $monthLabel;
                $data[] = (int) $monthlyHours;
            }

            $cursor->addMonth(); 
        } 

        return [
            'label'  => $topEmployee->first_name . ' ' . $topEmployee->last_name,
            'labels' => $labels,
            'data'   => $data
        ];
    }
}