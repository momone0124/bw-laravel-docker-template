<?php

namespace App\Http\Controllers;

//追加
use App\Todo;
use Illuminate\Http\Request; //追記


class TodoController extends Controller
{
    public function index()
    {
        $todo = new Todo();
        $todos = $todo->all();

        return view('todo.index',['todos' => $todos]); 
    }

    public function create()
    {
    // TODO: 第一引数を指定
    return view('todo.create'); 
    }

    public function store(Request $request) 
    {
        $inputs = $request->all();//変更
        dd($inputs);//追記

        $todo = new Todo();
        $todo->fill($inputs); //変更
        $todo->save();

        return redirect()->route('todo.index'); 

    }

}

