<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'site_name',
        'department_id',
    ];

    /**
     * TASK 1 — Un progetto appartiene a un dipartimento.
     * Definisci la relazione Eloquent corretta (belongsTo).
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * TASK 2 — Un progetto può coinvolgere più dipendenti (Many-to-Many).
     * Include il campo 'hours' della tabella pivot e i timestamp.
     */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class)
                    ->withPivot('hours')
                    ->withTimestamps();
    }
}