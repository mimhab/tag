<?php

namespace Mimhab\Tag\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Mimhab\Tag\Models\Tag;

class TagController extends BaseController{

    public function store(Request $request){

        $validated=$request->validate([
            'name'=>'required|max:255|unique:tags',
            'type'=>'nullable',
            'slug'=>'nullable'
        ]);

        //todoo =>take slug from user preferred slug method later 
             

      $model=  Tag::create($validated);
      return response()->json(['msg'=>'tag created successfully','model'=>$model],200);
 
      
    }

}