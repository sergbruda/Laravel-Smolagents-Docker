<div class="card" style="padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <div>
            <span style="font-size: 1.5em; font-weight: bold; color: var(--text-color);">⭐ Уровень {{ $user->level }}</span>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 0.9em; color: var(--badge-gray);">🔥 Стик: {{ $streak }} дн.</div>
        </div>
    </div>

    <!-- Полоска прогресса XP -->
    <div style="background: var(--input-border); border-radius: 10px; overflow: hidden; height: 20px; position: relative;">
        <div style="background: linear-gradient(90deg, #f39c12, #e67e22); height: 100%; width: {{ $user->xp_progress }}%; transition: width 0.5s ease; border-radius: 10px;"></div>
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 0.8em; font-weight: bold; color: white; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">
            {{ $user->xp }} / {{ $user->xp_for_next_level }} XP
        </div>
    </div>
    <div style="text-align: right; font-size: 0.85em; margin-top: 5px; color: var(--badge-gray);">
        До следующего уровня: <b>{{ $user->xp_remaining }} XP</b>
    </div>
</div>
