<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployerController;

Route::prefix('employers')->group(function () {
    Route::get('/', [EmployerController::class, 'index']);          // Lister tous les employés
    Route::post('/', [EmployerController::class, 'store']);         // Ajouter un employé
    Route::get('{id}', [EmployerController::class, 'show']);        // Voir un employé par ID
    Route::put('{id}', [EmployerController::class, 'update']);      // Modifier un employé
    Route::delete('{id}', [EmployerController::class, 'destroy']);  // Supprimer un employé
});
