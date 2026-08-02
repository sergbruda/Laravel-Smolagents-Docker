<?php

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

uses(RefreshDatabase::class);

beforeEach(function () {
    Event::fake();
    config(["scout.driver" => "null"]);
});

test("главная страница открывается", function () {
    $user = User::factory()->create();
    $this->actingAs($user)->get("/")->assertStatus(200)->assertSee("Погодник"); 
});

test("юзер может создать заметку", function () {
    $user = User::factory()->create();
    $this->actingAs($user)->post("/notes", [
        "title" => "Фичер-тест заметка",
        "content" => "Проверка логики создания"
    ])->assertRedirect("/"); 
    $this->assertDatabaseHas("notes", ["title" => "Фичер-тест заметка", "user_id" => $user->id]);
});
