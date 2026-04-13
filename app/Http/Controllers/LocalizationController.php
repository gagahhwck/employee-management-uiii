<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\App;

class LocalizationController extends Controller
{
  public function index($locale)
  {
      $availLocale = ['en' => 'en', 'id' => 'id'];
      if (array_key_exists($locale, $availLocale)) {
          session()->put('locale', $locale);
          App::setLocale($locale);
      }

      if (request()->ajax()) {
          return response()->json(['success' => true, 'locale' => $locale]);
      }

      return redirect()->back();
  }
}
