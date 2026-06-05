<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'start_date', 'director_id'];

    /**
     * Converte automaticamente la colonna in un oggetto data Carbon.
     */
    protected $casts = [
        'start_date' => 'date',
    ];

    /**
     * Un dipartimento ha un direttore (che è un impiegato/Employee).
     * Questa è la relazione che mancava e causava l'errore!
     */
    public function director(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'director_id');
    }

    /**
     * Un dipartimento ha molti progetti.
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Un dipartimento ha molti dipendenti.
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}