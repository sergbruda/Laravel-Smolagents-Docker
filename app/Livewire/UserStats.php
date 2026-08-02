<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class UserStats extends Component
{
    public function render()
    {
        // Берем свежие данные пользователя
        $user = Auth::user();
        
        // Заглушка для стрика (замени на свою логику, если считаешь реальный стрик из БД)
        $streak = $user->streak ?? 0; 

        return view('livewire.user-stats', [
            'user' => $user,
            'streak' => $streak
        ]);
    }
}
