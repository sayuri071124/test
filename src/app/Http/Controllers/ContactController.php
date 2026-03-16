<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Product;
use App\Category;


class ContactController extends Controller
{
  public function index(Request $request)  //
  {
    $category = new Category;
    $categories = $category->getLists();
    $searchWord = $request->input('searchWord');
    $categoryId = $request->input('categoryId');

    return view('index');[
        'categories' => $categories,
        'searchWord' => $searchWord,
        'categoryId' => $categoryId
    ];
  }
  public function search(Request $request)
  {
       $searchWord = $request->input('searchWord');
       $categoryId = $request->input('categoryId');

       $query = Product::query();
  }
}

