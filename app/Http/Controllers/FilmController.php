<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Director;
use App\Models\Film;
use App\Models\Genre;
use App\Models\Language;
use App\Models\Person;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FilmController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Film::with(['language', 'country', 'genre', 'studio', 'directors', 'actors']);

        if ($request->filled('actor')) {
            $actor = $request->input('actor');
            $query->whereHas('actors', fn ($q) => $q->where('name', 'like', "%{$actor}%"));
        }
        if ($request->filled('studio')) {
            $studio = $request->input('studio');
            $query->whereHas('studio', fn ($q) => $q->where('studio', 'like', "%{$studio}%"));
        }
        if ($request->filled('genre')) {
            $genre = $request->input('genre');
            $query->whereHas('genre', fn ($q) => $q->where('name', 'like', "%{$genre}%"));
        }

        $films = $query->get();

        return view('films.index', compact('films'));
    }

    
    public function create()
    {
        return view('films.create', $this->dropdownData());
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'release_year'     => 'required|integer',
            'duration_minutes' => 'required|integer',
            'description'      => 'nullable|string',
            'language_id'      => 'required|integer',
            'country_id'       => 'required|integer',
            'genre_id'         => 'required|integer',
            'studio_id'        => 'required|integer',
            'rating_avg'       => 'nullable|numeric',
        ]);

        $validated['subtitles']  = $request->boolean('subtitles');
        $validated['film_cover'] = $this->coverFromUpload($request);

        $film = Film::create($validated);

        $this->syncDirectors($film, $request);
        $this->syncActors($film, $request);

        return redirect()->route('films.index');
    }

    
    public function edit(int $id)
    {
        $film = Film::with(['directors', 'actors'])->findOrFail($id);

        $data = $this->dropdownData();
        $data['film'] = $film;
        $data['current_director_ids'] = $film->directors->pluck('director_id')->all();
        $data['current_actor_ids']    = $film->actors->pluck('person_id')->all();

        return view('films.edit', $data);
    }

    
    public function update(Request $request, int $id)
    {
        $film = Film::findOrFail($id);

        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'release_year'     => 'required|integer',
            'duration_minutes' => 'required|integer',
            'description'      => 'nullable|string',
            'language_id'      => 'required|integer',
            'country_id'       => 'required|integer',
            'genre_id'         => 'required|integer',
            'studio_id'        => 'required|integer',
        ]);

        $validated['subtitles'] = $request->boolean('subtitles');

        
        $newCover = $this->coverFromUpload($request);
        $validated['film_cover'] = $newCover ?? $film->film_cover;

        $film->update($validated);

        $this->syncDirectors($film, $request);
        $this->syncActors($film, $request);

        return redirect()->route('films.index');
    }

        public function delete(int $id)
    {
        $film = Film::with(['language', 'country', 'genre', 'studio', 'directors', 'actors'])
            ->findOrFail($id);

        return view('films.delete', compact('film'));
    }

    
    public function destroy(int $id)
    {
        $film = Film::findOrFail($id);
        $film->directors()->detach();
        $film->actors()->detach();
        $film->delete();

        return redirect()->route('films.index');
    }

    
    public function rate(Request $request)
    {
        $validated = $request->validate([
            'film_id' => 'required|integer|min:1',
            'rating'  => 'required|integer|min:1|max:5',
        ]);

        $film = Film::findOrFail($validated['film_id']);

        DB::transaction(function () use ($film, $validated) {
            $film->ratings()->create(['rating' => $validated['rating']]);
            $film->recalculateRatingAvg();
        });

        return redirect()->route('films.edit', ['id' => $film->film_id]);
    }

    

    private function dropdownData(): array
    {
        return [
            'languages' => Language::all(),
            'countries' => Country::all(),
            'genres'    => Genre::all(),
            'studios'   => Studio::all(),
            'people'    => Person::orderBy('name')->get(),
            'directors' => Director::orderBy('name')->get(),
        ];
    }

    private function coverFromUpload(Request $request): ?string
    {
        if ($request->hasFile('film_cover') && $request->file('film_cover')->isValid()) {
            
            return file_get_contents($request->file('film_cover')->getRealPath());
        }
        return null;
    }

    private function syncDirectors(Film $film, Request $request): void
    {
        $ids = $request->input('director_ids', []);

        foreach ((array) $request->input('new_director_names', []) as $name) {
            $name = trim($name);
            if ($name !== '') {
                $ids[] = Director::create(['name' => $name])->director_id;
            }
        }

        $film->directors()->sync($ids);
    }

    private function syncActors(Film $film, Request $request): void
    {
        $ids = $request->input('actor_ids', []);

        foreach ((array) $request->input('new_actor_names', []) as $name) {
            $name = trim($name);
            if ($name !== '') {
                $ids[] = Person::create(['name' => $name])->person_id;
            }
        }

       
        $syncData = [];
        foreach ($ids as $personId) {
            $syncData[$personId] = ['role_id' => 2];
        }
        $film->actors()->sync($syncData);
    }
}
