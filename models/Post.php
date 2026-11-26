<?php
use Carbon\Carbon;

class Post
{
    public $title;
    public $content;
    public $date;

    public function __construct($title, $content, $date)
    {
        $this->title   = $title;
        $this->content = $content;
        $this->date    = $date;
    }

    // Дата у форматі д.м.р (через бібліотеку Carbon)
    public function formattedDate()
    {
        return Carbon::parse($this->date)->format('d.m.Y');
    }

    public static function getAll()
    {
        return [
            new Post("Мій перший пост", "Це приклад **першого** поста в блозі.", "2026-11-01"),
            new Post("MVC у PHP", "MVC - це розділення коду на три частини:\n\n- Model\n- View\n- Controller", "2026-11-05"),
            new Post("Composer", "*Composer* - менеджер залежностей для PHP.", "2026-11-10"),
            new Post("GitHub", "GitHub - сервіс для зберігання та спільної роботи над кодом.", "2026-11-15"),
            new Post("Наступний крок", "Далі можна додати пошук, `Markdown` або базу даних.", "2026-11-20"),
        ];
    }

    // Пошук за назвою (без урахування регістру)
    public static function search($query)
    {
        $result = [];
        foreach (self::getAll() as $post) {
            if (mb_stripos($post->title, $query) !== false) {
                $result[] = $post;
            }
        }
        return $result;
    }
}
