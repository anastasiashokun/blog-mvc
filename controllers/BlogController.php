<?php
require_once __DIR__ . '/../models/Post.php';

class BlogController
{
    public function showAllPosts()
    {
        // Рядок пошуку з форми (метод GET)
        $query = trim($_GET['q'] ?? '');

        if ($query !== '') {
            $posts = Post::search($query);
        } else {
            $posts = Post::getAll();
        }

        include __DIR__ . '/../views/postsView.php';
    }
}
