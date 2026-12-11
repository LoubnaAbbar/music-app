<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlaylistRequest;
use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class PlaylistController extends Controller
{
    public function index()
    {
        $playlists = request()->user()->playlists()->withCount('tracks')->get();

        return Inertia::render('Playlist/Index', [
            'playlists' => $playlists,
        ]);
    }

    public function create()
    {
        $tracks = Track::where('display', true)->orderBy('title')->get();

        return Inertia::render('Playlist/Create', [
            'tracks' => $tracks,
        ]);
    }

    public function store(PlaylistRequest $request)
    {
        $tracks = Track::whereIn('uuid', $request->tracks)->where('display', true)->get();

        if ($tracks->count() !== count($request->tracks)) {
            throw ValidationException::withMessages(['tracks' => 'Musique invalide']);
        }

        $playlist = Playlist::create([
            'uuid' => 'ply-' . Str::uuid(),
            'user_id' => $request->user()->id,
            'title' => $request->title,
        ]);

        $playlist->tracks()->attach($tracks->pluck('id'));

        return redirect()->route('playlists.index');
    }

    public function show(Playlist $playlist)
    {
        //
    }

    public function edit(Playlist $playlist)
    {
        abort_if($playlist->user_id !== request()->user()->id, 403);

        $tracks = Track::where('display', true)->orderBy('title')->get();

        return Inertia::render('Playlist/Edit', [
            'playlist' => $playlist->load('tracks'),
            'tracks' => $tracks,
        ]);
    }

    public function update(PlaylistRequest $request, Playlist $playlist)
    {
        abort_if($playlist->user_id !== $request->user()->id, 403);

        $tracks = Track::whereIn('uuid', $request->tracks)->where('display', true)->get();

        if ($tracks->count() !== count($request->tracks)) {
            throw ValidationException::withMessages(['tracks' => 'Musique invalide']);
        }

        $playlist->title = $request->title;
        $playlist->save();

        $playlist->tracks()->sync($tracks->pluck('id'));

        return redirect()->route('playlists.index');
    }

    public function destroy(Playlist $playlist)
    {
        abort_if($playlist->user_id !== request()->user()->id, 403);

        $playlist->tracks()->detach();
        $playlist->delete();

        return redirect()->back();
    }
}