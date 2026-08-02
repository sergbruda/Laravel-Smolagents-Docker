<?php

use Spatie\Health\Http\Controllers\HealthCheckResultsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExportController;

// Проверка здоровья
Route::get('/health', HealthCheckResultsController::class);

// Гостевые страницы
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Защищенные страницы
Route::middleware('auth')->group(function () {
    Route::get('/', [NoteController::class, 'index']);
    
    // Заметки
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::put('/notes/{id}', [NoteController::class, 'update'])->name('notes.update');
    Route::get("/notes/{id}/edit", [NoteController::class, "edit"])->name("notes.edit");
    Route::delete('/notes/{id}', [NoteController::class, 'destroy'])->name('notes.destroy');
    Route::get('/notes/{id}/export', [ExportController::class, 'export'])->name('notes.export');

    // Канбан
    Route::get('/kanban', [NoteController::class, 'kanban'])->name('notes.kanban');
    // Подстраховка от 405 ошибки (GET запрос на заметку)
    Route::get("/notes/{id}", function () { return redirect("/"); });
    
    // НОВОЕ: Массовое обновление порядка и статусов (Bulk Sync)
    Route::post('/kanban/sync', [NoteController::class, 'syncKanban'])->name('kanban.sync');

    // ИИ Перефразирование
    Route::post('/notes/{id}/ai-paraphrase', [NoteController::class, 'aiParaphrase'])->name('notes.ai');

    // API Геймификации
    Route::get('/api/user/stats', function () {
        $user = Auth::user();
        return response()->json([
            'level' => $user->level, 'xp' => $user->xp, 'xp_progress' => $user->xp_progress,
            'xp_for_next_level' => $user->xp_for_next_level, 'xp_remaining' => $user->xp_remaining,
            'streak' => $user->streak ?? 0
        ]);
    })->name('api.user.stats');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
    Route::get('/notes', function () { return redirect('/'); });
    Route::post('/agent/ask', function (\Illuminate\Http\Request $request) {
    $response = \Illuminate\Support\Facades\Http::timeout(120)
        ->post('http://newproject_agent:8000/run', [
            'prompt' => $request->input('prompt')
        ]);
    return $response->json();
});
