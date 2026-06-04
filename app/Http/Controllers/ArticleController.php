<?php
namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        dd($articles); // Это выведет содержимое переменной и остановит выполнение
        return view('articles.list', compact('articles'));
    }
}
