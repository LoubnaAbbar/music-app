<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class TrackController extends Controller
{
    public function index()
    {
        $tracks = Track::where('display', true)->orderBy('title')->get();

        return Inertia::render('Track/Index', [
            'tracks' => $tracks,
        ]);
    }

    public function create()
    {
        return Inertia::render('Track/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'display' => ['required', 'boolean'],
            'image' => ['required', 'image'],
            'music' => ['required', 'file', 'mimes:mp3,wav'],
        ]);

        $imagePath = $request->file('image')->store('tracks/images');
        $musicPath = $request->file('music')->store('tracks/musics');

        Track::create([
            'uuid' => Str::uuid(),
            'title' => $request->title,
            'artist' => $request->artist,
            'display' => $request->boolean('display'),
            'image' => '/storage/' . $imagePath,
            'music' => '/storage/' . $musicPath,
        ]);

        return redirect()->route('tracks.index');
    }



    public function edit(Track $track)
    {
        return Inertia::render('Track/Edit', [
            'track' => $track,
        ]);
    }

    public function update(Request $request, Track $track)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
        ]);

        $track->title = $request->title;
        $track->artist = $request->artist;
        $track->save();

        return redirect()->route('tracks.index');
    }

    public function destroy(Track $track)
    {
        $track->delete();

        return redirect()->back();
    }

    
    }