<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        static::creating(function ($model) {
            // Use Auth::id() instead of Auth::user() to prevent full model hydration loops
            if (Auth::check()) {
                $user = Auth::user();
                if ($user && $user->user_type !== 'super_admin' && !$model->school_id) {
                    $model->school_id = $user->school_id;
                }
            }
        });

        static::addGlobalScope('tenant', function (Builder $builder) {
            // CRITICAL INF LOOP BYPASS: If we are already looking up the authenticated user, 
            // skip applying the scope entirely to avoid self-recursion.
            if ($builder->getModel() instanceof \App\Models\User) {
                return;
            }

            // Cleanly check the underlying auth guard session cache without triggering a lookup query
            if (Auth::hasUser()) {
                $user = Auth::user();
                if ($user && $user->user_type !== 'super_admin' && !empty($user->school_id)) {
                    $builder->where($builder->getModel()->getTable() . '.school_id', $user->school_id);
                }
            }
        });
    }
}