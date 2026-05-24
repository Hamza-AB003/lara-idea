<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreideaRequest;
use App\Http\Requests\UpdateideaRequest;
use App\IdeaStatus;
use App\Models\idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $idea = Auth::user()
            ->ideas()
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->get();
        $statuses = IdeaStatus::cases();

        return view('idea.index', [
            'ideas' => $idea,
            'statuses' => $statuses,
            'statusCounts' => idea::statusCounts(Auth::user()),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): void
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreideaRequest $request): void
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(idea $idea): void
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(idea $idea): void
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateideaRequest $request, idea $idea): void
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(idea $idea): void
    {
        //
    }
}
