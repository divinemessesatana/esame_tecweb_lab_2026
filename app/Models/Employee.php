<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Employee extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'ssn',
        'bdate',
        'address',
        'gender',
        'salary',
        'department_id'
    ];

    protected $casts = [
        'bdate' => 'date',
    ];

    // Relazione "Dirige"
    public function manage()
    {
        return $this->hasOne(Department::class);
    }

    // Relazione "Lavora"
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * TASK 2b — Un dipendente può lavorare su più progetti (Many-to-Many)[cite: 36, 39].
     * Include il campo 'hours' della tabella pivot e i timestamp[cite: 37, 41, 42].
     */
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class)
                    ->withPivot('hours')
                    ->withTimestamps();
    }
}