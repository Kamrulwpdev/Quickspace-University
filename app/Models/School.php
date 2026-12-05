<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'domain', 'status'])]
class School extends Model
{
    use HasFactory;

    /**
     * Relationship: A school has many users (admins, teachers, students, etc.).
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the current tier subscription allocation profile.
     */
    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }
}