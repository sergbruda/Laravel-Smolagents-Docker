<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Канбан-доска</title>
    <script src="http://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        :root { --bg: #f4f7f6; --card: #fff; --text: #333; --border: #eee; --shadow: rgba(0,0,0,0.05); --empty-color: #95a5a6; }
        [data-theme="dark"] { --bg: #1a1a2e; --card: #16213e; --text: #eaeaea; --border: #0f3460; --shadow: rgba(0,0,0,0.3); --empty-color: #555; }
        body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 20px; transition: all 0.3s; }
        .header { max-width: 1200px; margin: 0 auto 20px; display: flex; justify-content: space-between; align-items: center; }
        .google-search { width: 100%; max-width: 500px; padding: 12px 20px; border: 1px solid var(--border); border-radius: 24px; background: var(--card); color: var(--text); font-size: 16px; box-shadow: 0 2px 5px var(--shadow); outline: none; transition: 0.3s; }
        .google-search:focus { box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-color: #3498db; }
        .board { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .column { background: var(--bg); border-radius: 12px; padding: 15px; min-height: 400px; display: flex; flex-direction: column; }
        .col-header { font-size: 1.2em; font-weight: bold; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid var(--border); display: flex; justify-content: space-between; }
        .task-card { background: var(--card); padding: 15px; border-radius: 8px; margin-bottom: 10px; box-shadow: 0 2px 4px var(--shadow); cursor: grab; transition: transform 0.2s, box-shadow 0.2s, opacity 0.2s; border-left: 5px solid transparent; }
        .task-card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px var(--shadow); }
        .task-card.dragging { opacity: 0.4; transform: rotate(2deg); }
        .status-new { border-left-color: #3498db; }
        .status-in_progress { border-left-color: #f39c12; }
        .status-done { border-left-color: #2ecc71; }
        .drop-zone { min-height: 50px; border: 2px dashed transparent; border-radius: 8px; transition: 0.2s; flex-grow: 1; }
        .drop-zone.over { border-color: #3498db; background: rgba(52, 152, 219, 0.05); }
        .empty-state { text-align: center; padding: 40px 20px; color: var(--empty-color); font-size: 0.95em; }
        .badge { padding: 3px 8px; border-radius: 10px; font-size: 0.8em; color: white; text-decoration: none; display: inline-block; }
        a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="header">
    <h1>📋 Канбан-доска</h1>
    <div style="display: flex; gap: 15px; align-items: center;">
        <div x-data="{ search: '' }" style="width: 100%; max-width: 500px;">
            <input type="text" x-model="search" @input="$dispatch('search', search)" class="google-search" placeholder="🔍 Поиск задач...">
        </div>
        <a href="/" class="badge" style="background: #95a5a6; padding: 10px 15px;">Назад</a>
    </div>
</div>

<div class="board" x-data="kanbanBoard()" @search.window="searchTerm = $event.detail">
    
    <!-- Колонка: Новые -->
    <div class="column">
        <div class="col-header" style="color: #3498db;">Новые <span x-text="getFilteredNotes('new').length"></span></div>
        <div class="drop-zone" @dragover.prevent="onDragOver($event)" @dragleave="onDragLeave($event)" @drop.prevent="onDrop($event, 'new')">
            <template x-for="note in getFilteredNotes('new')" :key="note.id">
                <!-- ВАЖНО: :data-id для расчета порядка -->
                <div class="task-card status-new" draggable="true" :data-id="note.id" @dragstart="onDragStart($event, note)">
                    <strong x-text="note.title"></strong>
                    <div style="margin-top: 8px; font-size: 0.9em; color: #666;" x-html="note.content"></div>
                </div>
            </template>
            <!-- Пустое состояние (Полировка) -->
            <div x-show="getFilteredNotes('new').length === 0 && !draggedNote" class="empty-state">
                📥 Перетащите задачу сюда
            </div>
        </div>
    </div>

    <!-- Колонка: В работе -->
    <div class="column">
        <div class="col-header" style="color: #f39c12;">В работе <span x-text="getFilteredNotes('in_progress').length"></span></div>
        <div class="drop-zone" @dragover.prevent="onDragOver($event)" @dragleave="onDragLeave($event)" @drop.prevent="onDrop($event, 'in_progress')">
            <template x-for="note in getFilteredNotes('in_progress')" :key="note.id">
                <div class="task-card status-in_progress" draggable="true" :data-id="note.id" @dragstart="onDragStart($event, note)">
                    <strong x-text="note.title"></strong>
                    <div style="margin-top: 8px; font-size: 0.9em; color: #666;" x-html="note.content"></div>
                </div>
            </template>
            <div x-show="getFilteredNotes('in_progress').length === 0 && !draggedNote" class="empty-state">
                ⏳ Задачи в процессе
            </div>
        </div>
    </div>

    <!-- Колонка: Готово -->
    <div class="column">
        <div class="col-header" style="color: #2ecc71;">Готово <span x-text="getFilteredNotes('done').length"></span></div>
        <div class="drop-zone" @dragover.prevent="onDragOver($event)" @dragleave="onDragLeave($event)" @drop.prevent="onDrop($event, 'done')">
            <template x-for="note in getFilteredNotes('done')" :key="note.id">
                <div class="task-card status-done" draggable="true" :data-id="note.id" @dragstart="onDragStart($event, note)">
                    <strong x-text="note.title"></strong>
                    <div style="margin-top: 8px; font-size: 0.9em; color: #666;" x-html="note.content"></div>
                </div>
            </template>
            <div x-show="getFilteredNotes('done').length === 0 && !draggedNote" class="empty-state">
                ✅ Выполненные задачи
            </div>
        </div>
    </div>
</div>


<script>
function kanbanBoard() {
    return {
        notes: @json($notes),
        draggedNote: null,
        searchTerm: '',
        
        getFilteredNotes(status) {
            return this.notes.filter(note => {
                const matchStatus = note.status === status;
                const matchSearch = note.title.toLowerCase().includes(this.searchTerm.toLowerCase()) || 
                                   (note.content && note.content.toLowerCase().includes(this.searchTerm.toLowerCase()));
                return matchStatus && matchSearch;
            });
        },
        
        onDragStart(event, note) {
            this.draggedNote = note;
            event.target.classList.add('dragging');
            event.dataTransfer.effectAllowed = 'move';
        },

        onDragOver(event) {
            event.currentTarget.classList.add('over');
        },

        onDragLeave(event) {
            if (!event.currentTarget.contains(event.relatedTarget)) {
                event.currentTarget.classList.remove('over');
            }
        },

        onDrop(event, newStatus) {
            event.currentTarget.classList.remove('over');
            if (!this.draggedNote) return;

            let noteId = this.draggedNote.id;
            
            let noteIndex = this.notes.findIndex(n => n.id === noteId);
            if (noteIndex !== -1) this.notes[noteIndex].status = newStatus;

            // ФИКС: Сохраняем зону ДО того, как зайдем в асинхронный $nextTick
            let dropZone = event.currentTarget;

            this.$nextTick(() => {
                let cards = dropZone.querySelectorAll('.task-card');
                let items = [];
                
                cards.forEach((card, index) => {
                    items.push({
                        id: parseInt(card.dataset.id), 
                        status: newStatus, 
                        order: index
                    });
                });

                fetch('/kanban/sync', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
                    },
                    body: JSON.stringify({ items: items })
                }).then(() => {
                    window.dispatchEvent(new CustomEvent('xp-updated'));
                });
            });

            this.draggedNote = null;
        }
    }
}
</script>
