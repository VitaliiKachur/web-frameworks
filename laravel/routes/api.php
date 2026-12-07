<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\InsuranceCaseController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\PolicyTypeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'getProducts']);
Route::get('/products/{id}', [ProductController::class, 'getProductItem']);
Route::post('/products', [ProductController::class, 'createProduct']);
Route::patch('/products/{id}', [ProductController::class, 'updateProduct']);
Route::delete('/products/{id}', [ProductController::class, 'deleteProduct']);

Route::get('/clients', [ClientController::class, 'getClients']);
Route::get('/clients/{id}', [ClientController::class, 'getClientById']);
Route::post('/clients', [ClientController::class, 'createClient']);
Route::patch('/clients/{id}', [ClientController::class, 'updateClientById']);
Route::delete('/clients/{id}', [ClientController::class, 'deleteClientById']);

Route::get('/agents', [AgentController::class, 'getAgents']);
Route::get('/agents/{id}', [AgentController::class, 'getAgentById']);
Route::post('/agents', [AgentController::class, 'createAgent']);
Route::patch('/agents/{id}', [AgentController::class, 'updateAgentById']);
Route::delete('/agents/{id}', [AgentController::class, 'deleteAgentById']);

Route::get('/policy-types', [PolicyTypeController::class, 'getPolicyTypes']);
Route::get('/policy-types/{id}', [PolicyTypeController::class, 'getPolicyTypeById']);
Route::post('/policy-types', [PolicyTypeController::class, 'createPolicyType']);
Route::patch('/policy-types/{id}', [PolicyTypeController::class, 'updatePolicyTypeById']);
Route::delete('/policy-types/{id}', [PolicyTypeController::class, 'deletePolicyTypeById']);

Route::get('/policies', [PolicyController::class, 'getPolicies']);
Route::get('/policies/{id}', [PolicyController::class, 'getPolicyById']);
Route::post('/policies', [PolicyController::class, 'createPolicy']);
Route::patch('/policies/{id}', [PolicyController::class, 'updatePolicyById']);
Route::delete('/policies/{id}', [PolicyController::class, 'deletePolicyById']);

Route::get('/insurance-cases', [InsuranceCaseController::class, 'getInsuranceCases']);
Route::get('/insurance-cases/{id}', [InsuranceCaseController::class, 'getInsuranceCaseById']);
Route::post('/insurance-cases', [InsuranceCaseController::class, 'createInsuranceCase']);
Route::patch('/insurance-cases/{id}', [InsuranceCaseController::class, 'updateInsuranceCaseById']);
Route::delete('/insurance-cases/{id}', [InsuranceCaseController::class, 'deleteInsuranceCaseById']);
