<?php

namespace App\Http\Controllers;

use App\DTOs\LinkDTO;
use App\Http\Requests\Link\StoreRequest;
use App\Models\Link;
use App\Services\LinkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class LinkController extends Controller
{
    public function __construct(
        private readonly LinkService $linkService
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('view-any', Link::class);

        $links = $this->linkService->getUserLinks(Auth::user());
        $totalClicks = $this->linkService->getTotalClicks(Auth::user());

        return view('links.index', compact('links', 'totalClicks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Link::class);

        return view('links.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        Gate::authorize('create', Link::class);

        $dto = LinkDTO::fromArray($request->validated());
        $this->linkService->create($dto, Auth::user());

        return redirect()->route('links.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Link $link)
    {
        Gate::authorize('view', $link);

        $statistics = $this->linkService->getLinkStatistics($link);

        return view('links.show', compact('statistics'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Link $link)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Link $link)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Link $link)
    {
        Gate::authorize('delete', $link);

        $this->linkService->delete($link);
        return redirect()->route('links.index');
    }

    public function redirect(string $code)
    {
        $link = $this->linkService->getLinkByCode($code);

        if (!$link) {
            abort(404);
        }

        $this->linkService->captureRedirect($link, request()->getClientIp());

        return redirect($link->url);
    }
}
