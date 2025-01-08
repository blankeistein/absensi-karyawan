<?php

namespace App\Http\Controllers;

use App\Models\EventKalender;
use App\Http\Requests\StoreEventKalenderRequest;
use App\Http\Requests\UpdateEventKalenderRequest;

class EventKalenderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreEventKalenderRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreEventKalenderRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EventKalender  $eventKalender
     * @return \Illuminate\Http\Response
     */
    public function show(EventKalender $eventKalender)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\EventKalender  $eventKalender
     * @return \Illuminate\Http\Response
     */
    public function edit(EventKalender $eventKalender)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateEventKalenderRequest  $request
     * @param  \App\Models\EventKalender  $eventKalender
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateEventKalenderRequest $request, EventKalender $eventKalender)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EventKalender  $eventKalender
     * @return \Illuminate\Http\Response
     */
    public function destroy(EventKalender $eventKalender)
    {
        //
    }
}
