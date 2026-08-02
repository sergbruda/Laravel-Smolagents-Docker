<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function downloadNote($id)
    {
        $note = Note::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        
        $filename = str_replace(' ', '_', $note->title) . '.txt';
        $content = "Заголовок: {$note->title}\nДата: {$note->created_at}\n\n{$note->content}";

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filename);
    }
}
