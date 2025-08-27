<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class Notecontroller extends Controller
{
public function index()
    {
        return json_encode([
        'status'=>200,
        'message'=>'connected'
    ]);
    }

    public function store(Request $request)
    {
        $note=new Note();
        $note->title=$request->title;
        $note->description=$request->description;
        $note->notesaves();
    if($note){
        return json_encode([
        'status'=>205,
        'message'=>'note saved'
    ]);
    }
    else{
        return json_encode([
        'status'=>201,
        'message'=>'note not saved'
    ]);
     
    }}

    public function update(Request $request, Note $note)
    {
        $note->title=$request->title;
        $note->description=$request->description;
        $note->id=$request->note_id;
        $note->save();
        if($note){
            return json_encode([
            'status'=>208,
            'message'=>'note updated'
        ]);
        }
        else{
            return json_encode([
            'status'=>202,
            'message'=>'note not updated'
        ]);
         
        }
    }

    public function show(Note $note)
    {
           $note=[
            'status'=>204,
            'message'=>'note found',
            'data'=>$note];
        return json_encode(($note));
    }

    public function create()
    {
           $res=[
            'status'=>206,
            'message'=>'email already exists'
        ];
        return json_encode(($res));
    }
    public function edit(Note $note)
    { 
        $note=[
            'title'=>$note->title,
            'description'=>$note->description,
            'id'=>$note->note_id
        ];
        return json_encode([
            'status'=>503,
            'message'=>'note found',
            'data'=>$note
        ]);
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return json_encode('/notes');
    }
}
