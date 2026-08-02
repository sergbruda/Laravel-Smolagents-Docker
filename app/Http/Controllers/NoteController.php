<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class NoteController extends Controller
{
    public function index()
    {
        $searchTerm = request("search");
        $searchType = request("search_type", "fast"); // fast или deep
        $notes = null;

        if ($searchType === 'deep' && !empty($searchTerm)) {
            // УГЛУБЛЕННЫЙ ПОИСК: Meilisearch (Ищет по всему тексту, понимает опечатки)
            // Meilisearch сам вернет выделенные тегами <em> совпадения в свойстве _formatted
            $notes = Note::search($searchTerm)
                ->where('user_id', Auth::id())
                ->paginate(8);
        } else {
            // БЫСТРЫЙ ПОИСК: Только по заголовкам в БД (Мгновенный, минимальная нагрузка)
            $notes = Note::where("user_id", Auth::id())
                ->when($searchTerm, function($query, $search) {
                    $query->where("title", "like", "%{$search}%");
                })
                ->with("category")
                ->latest()
                ->paginate(8);
        }

        $categories = \App\Models\Category::all();
        $count = Note::where("user_id", Auth::id())->count();

        $weather = null;
        try {
            $response = Http::get("https://api.openweathermap.org/data/2.5/weather", [
                "q"     => config("weather.default_city"),
                "appid" => config("weather.api_key"),
                "units" => "metric",
                "lang"  => "ru"
            ]);
            
            if ($response->successful()) {
                $w = $response->json();
                $isRaining = isset($w["weather"][0]["main"]) && Str::contains(strtolower($w["weather"][0]["main"]), ["rain", "дождь", "ливень", "гроза"]);
                $weather = [
                    "temp" => round($w["main"]["temp"]),
                    "city" => $w["name"],
                    "desc" => $w["weather"][0]["description"],
                    "icon" => $w["weather"][0]["icon"],
                    "isRaining" => $isRaining
                ];
            }
        } catch (\Exception $e) { 
            \Log::error('WEATHER_ERROR: ' . $e->getMessage()); 
        }

        return view("notes.index", compact("notes", "categories", "count", "weather"));
    }

    public function store(Request $request)
    {
        $request->validate(["title" => "required|max:255"]);
        $note = Note::create(array_merge($request->only("title", "content", "category_id"), ["user_id" => Auth::id()]));
        event(new \App\Events\NoteCreated($note));
        $request->user()->increment("xp", 10);
        return redirect()->back()->with("success", "Заметка добавлена!");
    }

    public function edit($id)
    {
        \Log::info('AI_REQUEST_STARTED');
        $note = Note::where("id", $id)->where("user_id", Auth::id())->firstOrFail();
        $categories = \App\Models\Category::all();
        return view("notes.edit", compact("note", "categories"));
    }

    public function update(Request $request, $id)
    {
        $note = Note::where("id", $id)->where("user_id", Auth::id())->firstOrFail();
        $request->validate(["title" => "required|max:255"]);
        $note->update($request->only("title", "content", "category_id", "status"));
        return redirect()->back()->with("success", "Заметка обновлена!");
    }

    public function destroy($id)
    {
        $note = Note::where("id", $id)->where("user_id", Auth::id())->firstOrFail();
        $note->delete();
        return redirect()->back()->with("success", "Заметка удалена!");
    }

    public function kanban()
    {
        $notes = Note::where('user_id', Auth::id())->with('category')->orderBy('order')->get();
        $categories = \App\Models\Category::all();
        return view('notes.kanban', compact('notes', 'categories'));
    }

    public function syncKanban(Request $request)
    {
        $items = $request->items;
        if (!is_array($items)) return response()->json(['error' => 'Invalid data'], 400);

        foreach ($items as $item) {
            $noteId = (int) $item['id'];
            $allowedStatuses = ['new', 'in_progress', 'done'];
            $status = in_array($item['status'], $allowedStatuses) ? $item['status'] : 'new';
            $order = (int) $item['order'];

            Note::where('id', $noteId)->where('user_id', Auth::id())->update(['status' => $status, 'order' => $order]);
        }
        return response()->json(['success' => true]);
    }

    public function aiParaphrase(Request $request, $id)
    {
        set_time_limit(300); 
        try {
            $note = Note::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
            
            if (empty($note->content)) {
                return response()->json(['error' => 'У заметки нет текста']);
            }

            $textToFix = $note->content;

            $response = \Http::timeout(300)->post('http://ollama:11434/api/chat', [
                'model' => 'phi3:mini',
                'messages' => [
                    ['role' => 'system', 'content' => 'Перефразируй текст в одно короткое предложение (максимум 8 слов). Выведи ТОЛЬКО результат, без точек и кавычек.'],
                    ['role' => 'user', 'content' => $textToFix]
                ],
                'stream' => false,
                'options' => ['num_predict' => 20, 'num_ctx' => 512]
            ]);

            $newContent = json_decode($response->body(), true)['message']['content'] ?? 'Ошибка ИИ';
            
            // Сохраняем результат ТОЛЬКО в текст заметки!
            $note->update(['content' => $newContent]);
            
            return response()->json(['content' => $newContent]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

}