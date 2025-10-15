<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ComponentTestController extends Controller
{
  public function showComponent1()
  {
    $message = 'メッセージ123';
    // 書き方はフォルダー名のtestsとファイル名のcomponent-test1
    return view('tests.component-test1', compact('message'));
  }

  public function showComponent2()
  {
    // 書き方はフォルダー名のtestsとファイル名のcomponent-test1
    return view('tests.component-test2');
  }
}
