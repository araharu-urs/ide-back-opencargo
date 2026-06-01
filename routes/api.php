<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CamionController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\ViajeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']); // Pública
        Route::post('login', [AuthController::class, 'login']);       // Pública
    });

    Route::prefix('password')->group(function () {
        Route::post('email', [PasswordResetController::class, 'sendResetLinkEmail']);
        Route::post('reset', [PasswordResetController::class, 'reset']);
    });
//SOLO CON TOKEN
    Route::middleware('auth:sanctum')->group(function () {

        Route::prefix('users')->group(function () {
            Route::get('all', [UserController::class, 'index']);
            Route::post('token-notificacion', [UserController::class, 'updateNotificationToken']);
        });

        Route::prefix('roles')->group(function () {
            Route::get('all', [RolesController::class, 'index']);
        });

        Route::prefix('viajes')->group(function () {
            Route::get('/all', [ViajeController::class, 'index']);
            Route::get('/{viajeId}/detalle', [ViajeController::class, 'getViajeDetalle']);
            Route::get('/user/{userId}', [ViajeController::class, 'getByUser']);
            Route::post('/crear', [ViajeController::class, 'store']);
            Route::post('/crearOferta', [ViajeController::class, 'storeOferta']);
            Route::get('/{viajeId}/ofertas', [ViajeController::class, 'getOfertasByViaje']);
            Route::get('/ofertas/{ofertaId}/detalle', [ViajeController::class, 'getOfertaDetalle']);
        });

        Route::prefix('ofertas')->group(function () {
            Route::get('/{ofertaId}/detalle', [ViajeController::class, 'getOfertaDetalle']);
            Route::put('/{id}/aceptar', [ViajeController::class, 'aceptarOferta']);
            Route::put('/{id}/rechazar', [ViajeController::class, 'rechazarOferta']);
        });

        Route::prefix('negociaciones')->group(function () {
            Route::get('/{userId}/viajes', [CamionController::class, 'index']);
            Route::get('/{ofertaId}/detalle/{userId}', [ViajeController::class, 'getOfertaEnProcesoDetalle']);
        });

        Route::prefix('camiones')->group(function () {
            Route::get('/categorias', [ViajeController::class, 'getOfertasEnProcesoByUser']);
            Route::get('/usuario/{id}/agrupados', [CamionController::class, 'getCamionesByUserGroupedByCategoria']);
            Route::post('/registro', [CamionController::class, 'store']);
        });

        Route::prefix('chats')->group(function () {
            Route::post('/create', [ChatController::class, 'createChat']);
            Route::get('/{userId}', [ChatController::class, 'getUserChats']);
            Route::get('/messages/{chatId}', [ChatController::class, 'getChatMessages']);
            Route::post('/send-message', [ChatController::class, 'sendMessage']);
            Route::get('/{chatId}/{userId}/info', [ChatController::class, 'getChatInfo']);
        });
    });
});
