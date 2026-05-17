<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{

   /**
    * Test the editor.
    *
    */
   public function editor(Request $request)
   {
      return view('test.editor');
   }

   /**
    * Test the slider.
    *
    */
   public function slider(Request $request)
   {
      return view('test.slider');
   }

   /**
    * Test the tiny.
    *
    */
   public function tiny(Request $request)
   {
      return view('test.tiny');
   }

   /**
    * Test the tiny.
    *
    */
   public function quill(Request $request)
   {
      return view('test.quill');
   }
 
   /**
    * Test the jodit.
    *
    */
   public function jodit(Request $request)
   {
      return view('test.jodit');
   }
  
}
