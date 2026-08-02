cat << 'EOF' > ТУТ_ПУТЬ/views/partials/weather-forecast.blade.php
<div class="card">
    <h2>📅 Прогноз на 5 дней</div>
    <div class="forecast-grid">
        @if(isset($dailyForecast) && count($dailyForecast) > 0)
            @foreach($dailyForecast as $day => $data)
                @php 
                    $hour = (int) date("H", $data["icon_data"]["dt"]);
                    $isDaytime = ($hour >= 6 && $hour < 20);
                    $dayClass = $isDaytime ? "forecast-day forecast-daytime" : "forecast-nighttime";
                @endphp
                <div class="{{ $dayClass }}">
                    <div style="font-weight: bold; margin-bottom: 5px;">{{ date("d.m", $data["icon_data"]["dt"]) }}</div>
                    <img src="https://openweathermap.org/img/wn/{{ $data["icon_data"]["weather"][0]["icon"] }}@2x.png" alt="Иконка" style="width: 50px; height: 50px;">
                    <div style="font-size: 0.85em; margin: 5px 0;">{{ ucfirst($data["icon_data"]["weather"][0]["description"]) }}</div>
                    <div style="margin-top: 8px; font-weight: 600;"><span style="color: #e67e22;">☀️ {{ round($data["day_temp"]["main"]["temp"]) }}°</span></div>
                    <div style="font-size: 0.9em;"><span style="color: #3498db;">🌙 {{ round($data["night_temp"]["main"]["temp"]) }}°</span></div>
                @endphp
            @endforeach
        @else
            <p style="Прогноз недоступен.</p>
        @endif
    </div>
</div>