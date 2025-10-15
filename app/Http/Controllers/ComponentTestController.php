<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ComponentTestController extends Controller
{
  public function showComponent1()
  {
    // 書き方はフォルダー名のtestsとファイル名のcomponent-test1
    return view('tests.component-test1');
  }

  public function showComponent2()
  {
    // 書き方はフォルダー名のtestsとファイル名のcomponent-test1
    return view('tests.component-test2');
  }
}
