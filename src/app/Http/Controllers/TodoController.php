<?php

namespace App\Http\Controllers;

use App\Todo;
use Illuminate\Http\Request; 


class TodoController extends Controller
{
    public function index()
    {
        $todo = new Todo(); //TODOモデルのインスタンス作成
        $todos = $todo->all(); //todosテーブルの全レコードを取得

        return view('todo.index',['todos' => $todos]); 
    }

    public function create()
    {
        
    return view('todo.create');

    }

    public function store(Request $request) //Requestクラスのインスタンスとして渡される
    {
        $inputs = $request->all(); //送信されてきた全入力を連想配列で取得

        $todo = new Todo(); //TODOモデルのインスタンス作成
        $todo->fill($inputs); //連想配列の値をまとめて代入（$fillableに許可したカラムのみ）
        $todo->save(); 

        return redirect()->route('todo.index');

    }

}

