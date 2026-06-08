<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Director;
use App\Models\Film;
use App\Models\Person;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FilmApiController extends Controller
{
    // GET /api/films
    public function index(Request $request): JsonResponse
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

        $films = $query->get()->map(fn (Film $film) => $this->serialize($film));

        return response()->json([
            'success' => true,
            'data'    => $films,
            'count'   => $films->count(),
        ]);
    }

    // GET /api/films/{id}
    public function show(int $id): JsonResponse
    {
        $film = Film::with(['language', 'country', 'genre', 'studio', 'directors', 'actors'])->find($id);

        if (!$film) {
            return response()->json(['success' => false, 'error' => 'Film nem található'], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $this->serialize($film),
        ]);
    }

    // POST /api/films
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'release_year'     => 'nullable|integer',
            'duration_minutes' => 'nullable|integer',
            'description'      => 'nullable|string',
            'language_id'      => 'nullable|integer',
            'country_id'       => 'nullable|integer',
            'genre_id'         => 'nullable|integer',
            'studio_id'        => 'nullable|integer',
            'rating_avg'       => 'nullable|numeric',
        ]);

        $validated['subtitles']  = $request->boolean('subtitles');
        $validated['film_cover'] = $this->coverFromBase64($request->input('film_cover'));

        $film = Film::create($validated);

        $this->syncDirectors($film, $request);
        $this->syncActors($film, $request);

        return response()->json([
            'success' => true,
            'message' => 'Film sikeresen létrehozva',
            'id'      => $film->film_id,
        ], 201);
    }

    // PUT/PATCH /api/films/{id}
    public function update(Request $request, int $id): JsonResponse
    {
        $film = Film::find($id);

        if (!$film) {
            return response()->json(['success' => false, 'error' => 'Film nem található'], 404);
        }

        $validated = $request->validate([
            'title'            => 'sometimes|required|string|max:255',
            'release_year'     => 'nullable|integer',
            'duration_minutes' => 'nullable|integer',
            'description'      => 'nullable|string',
            'language_id'      => 'nullable|integer',
            'country_id'       => 'nullable|integer',
            'genre_id'         => 'nullable|integer',
            'studio_id'        => 'nullable|integer',
        ]);

        if ($request->has('subtitles')) {
            $validated['subtitles'] = $request->boolean('subtitles');
        }

        if ($request->filled('film_cover')) {
            $validated['film_cover'] = $this->coverFromBase64($request->input('film_cover'));
        }

        $film->update($validated);

        if ($request->has('director_ids') || $request->has('new_director_names')) {
            $this->syncDirectors($film, $request);
        }
        if ($request->has('actor_ids') || $request->has('new_actor_names')) {
            $this->syncActors($film, $request);
        }

        return response()->json([
            'success' => true,
            'message' => 'Film sikeresen frissítve',
        ]);
    }

    // DELETE /api/films/{id}
    public function destroy(int $id): JsonResponse
    {
        $film = Film::find($id);

        if (!$film) {
            return response()->json(['success' => false, 'error' => 'Film nem található'], 404);
        }

        $film->directors()->detach();
        $film->actors()->detach();
        $film->delete();

        return response()->json([
            'success' => true,
            'message' => 'Film sikeresen törölve',
        ]);
    }

    // POST /api/films/{id}/rate
    public function rate(Request $request, int $id): JsonResponse
    {
        $film = Film::find($id);

        if (!$film) {
            return response()->json(['success' => false, 'error' => 'Film nem található'], 404);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        DB::transaction(function () use ($film, $validated) {
            $film->ratings()->create(['rating' => $validated['rating']]);
            $film->recalculateRatingAvg();
        });

        return response()->json([
            'success' => true,
            'message' => 'Értékelés sikeresen hozzáadva',
        ]);
    }

    // --- Segédfüggvények ---

    private function serialize(Film $film): array
    {
        $data = $film->toArray();
        // A BLOB borítót base64-ben adjuk vissza, mint a régi API.
        if (!empty($film->film_cover)) {
            $data['film_cover'] = base64_encode($film->film_cover);
        }
        return $data;
    }

    private function coverFromBase64(?string $value): ?string
    {
        return !empty($value) ? base64_decode($value) : null;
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
