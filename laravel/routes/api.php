<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\InsuranceCaseController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\PolicyTypeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
| Access levels (Admin > Manager > Client), Gates are defined in AppServiceProvider:
|
| | Resource              | GET     | POST    | PATCH   | DELETE |
| |-----------------------|---------|---------|---------|--------|
| | products, policy-types| client  | admin   | admin   | admin  |
| | agents                | manager | admin   | admin   | admin  |
| | clients               | manager | manager | manager | admin  |
| | policies              | client  | manager | manager | admin  |
| | insurance-cases       | client  | client  | manager | admin  |
| | users                 | admin   | admin   | admin   | admin  |
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

    // --- Client and higher
    Route::middleware('can:client')->group(function () {
        Route::get('/products', [ProductController::class, 'getProducts']);
        Route::get('/products/{id}', [ProductController::class, 'getProductItem']);

        Route::get('/policy-types', [PolicyTypeController::class, 'getPolicyTypes']);
        Route::get('/policy-types/{id}', [PolicyTypeController::class, 'getPolicyTypeById']);

        Route::get('/policies', [PolicyController::class, 'getPolicies']);
        Route::get('/policies/{id}', [PolicyController::class, 'getPolicyById']);

        Route::get('/insurance-cases', [InsuranceCaseController::class, 'getInsuranceCases']);
        Route::get('/insurance-cases/{id}', [InsuranceCaseController::class, 'getInsuranceCaseById']);
        Route::post('/insurance-cases', [InsuranceCaseController::class, 'createInsuranceCase']);
    });

    // --- Manager and higher
    Route::middleware('can:manager')->group(function () {
        Route::get('/agents', [AgentController::class, 'getAgents']);
        Route::get('/agents/{id}', [AgentController::class, 'getAgentById']);

        Route::get('/clients', [ClientController::class, 'getClients']);
        Route::get('/clients/{id}', [ClientController::class, 'getClientById']);
        Route::post('/clients', [ClientController::class, 'createClient']);
        Route::patch('/clients/{id}', [ClientController::class, 'updateClientById']);

        Route::post('/policies', [PolicyController::class, 'createPolicy']);
        Route::patch('/policies/{id}', [PolicyController::class, 'updatePolicyById']);

        Route::patch('/insurance-cases/{id}', [InsuranceCaseController::class, 'updateInsuranceCaseById']);
    });

    // --- Admin only
    Route::middleware('can:admin')->group(function () {
        Route::post('/products', [ProductController::class, 'createProduct']);
        Route::patch('/products/{id}', [ProductController::class, 'updateProduct']);
        Route::delete('/products/{id}', [ProductController::class, 'deleteProduct']);

        Route::post('/policy-types', [PolicyTypeController::class, 'createPolicyType']);
        Route::patch('/policy-types/{id}', [PolicyTypeController::class, 'updatePolicyTypeById']);
        Route::delete('/policy-types/{id}', [PolicyTypeController::class, 'deletePolicyTypeById']);

        Route::post('/agents', [AgentController::class, 'createAgent']);
        Route::patch('/agents/{id}', [AgentController::class, 'updateAgentById']);
        Route::delete('/agents/{id}', [AgentController::class, 'deleteAgentById']);

        Route::delete('/clients/{id}', [ClientController::class, 'deleteClientById']);
        Route::delete('/policies/{id}', [PolicyController::class, 'deletePolicyById']);
        Route::delete('/insurance-cases/{id}', [InsuranceCaseController::class, 'deleteInsuranceCaseById']);

        Route::get('/users', [UserController::class, 'getUsers']);
        Route::get('/users/{id}', [UserController::class, 'getUserById']);
        Route::post('/users', [UserController::class, 'createUser']);
        Route::patch('/users/{id}/role', [UserController::class, 'updateUserRole']);
        Route::delete('/users/{id}', [UserController::class, 'deleteUserById']);
    });
});
