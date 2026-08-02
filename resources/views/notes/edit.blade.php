@extends('layouts.app')
@section('content')
<div class="container">
<h2>Редактировать заметку</h2>
<article>
<form method="POST" action="/notes/{{ $note->id }}">
@method('PUT')
@csrf
<label>Заголовок:</label>
<input name="title" required value="{{ $note->title }}">
<label>Категория:</label>
<select name="category_id">
<option value="">-- Без категории --</option>
@foreach($categories as $cat)
<option value="{{ $cat->id }}" {{ $note->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
<br><br>
<label>Статус (для Канбана):</label>
<select name="status">
    <option value="new" {{ $note->status == 'new' ? 'selected' : '' }}>📌 Новые</option>
    <option value="in_progress" {{ $note->status == 'in_progress' ? 'selected' : '' }}>🔄 В работе</option>
    <option value="done" {{ $note->status == 'done' ? 'selected' : '' }}>✅ Выполнены</option>
</select>
@endforeach
</select>
<label>Текст:</label>
<textarea name="content" rows="3" required>{{ $note->content }}</textarea>
<button type="submit" class="primary">Обновить</button>
<a href="/" class="btn btn-secondary">Назад к заметкам</a>
</form>
</article>
</div>
@endsection
