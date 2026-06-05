@extends('layouts.app')

@section('content') 

<h1 class="mt-4 mb-4">Lista Impiegati</h1>

<div class="row" >
    <div class="col-md-12">
        <a href="{{ route('employees.create') }}" class="btn btn-primary float-end mt-3 mb-4">
            <i class="bi bi-plus-lg"></i>&nbsp;Crea Impiegato</a>

        <table class="table table-striped table-hover align-middle text-center">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Secondo Nome (Iniz.)</th>
                    <th scope="col">Cognome</th>
                    <th scope="col">CF (SSN)</th>
                    <th scope="col">Data di Nascita</th>
                    <th scope="col">Indirizzo</th>
                    <th scope="col">Genere</th>
                    <th scope="col">Stipendio</th>
                    <th scope="col">Dipartimento</th>
                    <th scope="col">Azioni</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                <tr>
                    <td>{{ $employee->id }}</td>                                
                    <td>{{ $employee->first_name }}</td>
                    <td>{{ $employee->middle_name }}</td>
                    <td>{{ $employee->last_name }}</td>
                    <td>{{ $employee->ssn }}</td>
                    
                    {{-- CORREZIONE SICUREZZA DATA: Converte la stringa bdate in oggetto Carbon prima della formattazione --}}
                    <td>{{ $employee->bdate ? \Carbon\Carbon::parse($employee->bdate)->format('d/m/Y') : '' }}</td>
                    
                    <td>{{ $employee->address }}</td>
                    <td>
                        @if ($employee->gender == 'M' || $employee->gender == 'Maschio')
                            <i class="bi bi-gender-male" style="color: steelblue;"></i> M
                        @elseif ($employee->gender == 'F' || $employee->gender == 'Femmina')
                            <i class="bi bi-gender-female" style="color: deeppink;"></i> F
                        @else                         
                            {{ $employee->gender }}
                        @endif
                    </td>
                    <td>{{ $employee->salary }}</td>
                    <td>{{ $employee->department?->name }}</td>
                    <td>
                        <div class="d-grid gap-3 d-md-block mb-1">
                            <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-pencil-fill"></i>&nbsp;Modifica
                            </a>
                        
                            <button class="btn btn-danger btn-sm btn-delete"
                                    data-url="{{ route('employees.destroy', $employee->id) }}">
                                <i class="bi bi-trash3-fill"></i>&nbsp;Elimina
                            </button>
                        </div>
                        <div class="d-grid gap-3 d-md-block mb-1">
                            <a href="{{ route('employee-project.create', ['employee_id' => $employee->id]) }}" class="btn btn-success btn-sm">
                                <i class="bi bi-folder-plus"></i>&nbsp;Aggiungi Progetto
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        {{-- Paginazione --}}
        <div class="d-flex justify-content-end mt-3 g-3">
            {{ $employees->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @vite(['resources/js/delete_alert.js', 'resources/js/ajax/delete_alert.js'])
@endpush