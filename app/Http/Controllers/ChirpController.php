<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChirpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chirps = [
          [
            'author' => 'sonofawitch',
            'message' => 'Just finished Bayonetta 3, its alright, not better than 2 especially not better than 1',
            'time' => '5 minutes ago',
          ],
          [
            'author' => 'StupidSexyKyle',
            'message' => 'This crimson mod is insane, even better than the switch special edition for DMC 3!',
            'time' => '10 minutes ago',
          ],
          [
            'author' => 'vergil',
            'message' => 'IntelliSense? More like STOPPPP INTERRUPTING ME TYPIINGGGG',
            'time' => '1 hour ago',
          ],
        ];
        return view('home', ['chirps' => $chirps]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}