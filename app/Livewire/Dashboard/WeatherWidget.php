<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Facades\Http;
use Livewire\Component;

class WeatherWidget extends Component
{
    /**
     * Данные для графиков и погоды.
     * Если API недоступно, здесь будет null,
     * что позволит шаблону безопасно скрыть блок.
     */
    public ?array $weatherData = null;

    /**
     * Инициализация компонента при загрузке страницы.
     * Весь внешний код из коммита b68f9e6 оборачивается в try-catch.
     */
    public function mount(): void
    {
        // Защита от падения всей страницы (Fail-safe)
        try {
            // Сюда вставляем вашу логику из старого кода b68f9e6.
            // Пример получения данных о погоде:
            $response = Http::get('https://api.weather.com/v3/wx/conditions/current', [
                'apiKey' => config('services.weather.key'),
                'geocode' => '55.7558,37.6176',
                'format' => 'json',
            ])->throw(); // throw() принудительно вызовет исключение при ошибке HTTP

            // Если вам нужны были графики из БД, запрос к ним тоже идет сюда:
            // $chartsData = DB::table('stats')->whereDate('created_at', today())->get();

            $this->weatherData = $response->json(); 
            // или $this->weatherData = ['weather' => ..., 'charts' => $chartsData];

        } catch (\Throwable $e) {
            // Отправляем ошибку в логи (Laravel Telescope, Sentry или просто storage/logs),
            // но не показываем пользователю белый экран.
            report($e); 
            
            // Явно присваиваем null. Это критически важно.
            // Если оставить свойство незаполненным или передать пустую строку,
            // Alpine.js может попытаться обратиться к несуществующим полям объекта.
            $this->weatherData = null; 
        }
    }

    public function render()
    {
        return view('livewire.dashboard.weather-widget');
    }
}
