<?php

namespace App\Http\Controllers;

use App\Models\Condition;
use Illuminate\Http\Request;

class ConditionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            //
      $condition = condition::orderBy('id','desc')->paginate(10);
      //
      return view('condition.index',compact('condition'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('condition.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validatedData = $request->validate([
            'condition_name' => 'required|unique:conditions,condition_name'
        ]);

        Condition::create($validatedData);

        return redirect()->route('condition.index')->with('success', 'New condition added');

    }

    /**
     * Display the specified resource.
     */
    public function show(Condition $condition)
    {
        return view('condition.show', compact('condition'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Condition $condition)
    {
        return view('condition.edit', compact('condition'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Condition $condition)
    {
         $validatedData = $request->validate([
            'condition_name' => 'required|unique:condition,condition_name'
        ]);

        $condition->uptade($validatedData);

        return redirect()->route('condition.index')->with('success', 'update berhasil');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Condition $condition)
    {
         $condition->delete();
        return redirect()->route('condition.index')->with('success', "berhasil menghapus"); 
   }
    
}
