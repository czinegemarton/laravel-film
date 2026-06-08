@extends('layouts.app')

@section('content')
<style>
    label { color: azure; }
    h1 { color: azure; }
</style>
<h1>Film szerkesztése</h1>

<form method="post" action="{{ route('films.update', ['id' => $film->film_id]) }}" enctype="multipart/form-data">
    @csrf

    <label>Cím:<br>
        <input type="text" name="title" required value="{{ old('title', $film->title) }}">
    </label><br>

    <label>Év:<br>
        <input type="number" name="release_year" required value="{{ old('release_year', $film->release_year) }}">
    </label><br>

    <label>Leírás:<br>
        <textarea name="description" rows="4">{{ old('description', $film->description) }}</textarea>
    </label><br>

    <label>Nyelv:<br>
        <select name="language_id" required>
            @foreach ($languages as $lang)
                <option value="{{ $lang->lang_id }}" @selected($lang->lang_id == $film->language_id)>
                    {{ $lang->language }}
                </option>
            @endforeach
        </select>
    </label><br>

    <label>Ország:<br>
        <select name="country_id" required>
            @foreach ($countries as $country)
                <option value="{{ $country->country_id }}" @selected($country->country_id == $film->country_id)>
                    {{ $country->country }}
                </option>
            @endforeach
        </select>
    </label><br>

    <label>Kategória:<br>
        <select name="genre_id" required>
            @foreach ($genres as $genre)
                <option value="{{ $genre->genre_id }}" @selected($genre->genre_id == $film->genre_id)>
                    {{ $genre->name }}
                </option>
            @endforeach
        </select>
    </label><br>

    <label>Stúdió:<br>
        <select name="studio_id" required>
            @foreach ($studios as $studio)
                <option value="{{ $studio->studio_id }}" @selected($studio->studio_id == $film->studio_id)>
                    {{ $studio->studio }}
                </option>
            @endforeach
        </select>
    </label><br>

    <label>Rendezők:<br>
        <select name="director_ids[]" multiple size="5">
            @foreach ($directors as $director)
                <option value="{{ $director->director_id }}" @selected(in_array($director->director_id, $current_director_ids))>
                    {{ $director->name }}
                </option>
            @endforeach
        </select><br>
        <small>Több rendező kijelöléséhez tartsd lenyomva a Ctrl billentyűt.</small>
    </label><br>

    <label>Új rendezők hozzáadása:<br>
        <input type="text" name="new_director_names[]" placeholder="Rendező neve 1"><br>
        <input type="text" name="new_director_names[]" placeholder="Rendező neve 2"><br>
        <input type="text" name="new_director_names[]" placeholder="Rendező neve 3"><br>
    </label><br>

    <label>Színészek:<br>
        <select name="actor_ids[]" multiple size="10">
            @foreach ($people as $person)
                <option value="{{ $person->person_id }}" @selected(in_array($person->person_id, $current_actor_ids))>
                    {{ $person->name }}
                </option>
            @endforeach
        </select><br>
        <small>Több színész kijelöléséhez tartsd lenyomva a Ctrl billentyűt.</small>
    </label><br>

    <label>Új színészek hozzáadása:<br>
        <input type="text" name="new_actor_names[]" placeholder="Színész neve 1"><br>
        <input type="text" name="new_actor_names[]" placeholder="Színész neve 2"><br>
        <input type="text" name="new_actor_names[]" placeholder="Színész neve 3"><br>
    </label><br>

    <label>Film borító:<br>
        <input type="file" name="film_cover" accept="image/*">
        @if (!empty($film->film_cover))
            <br><small>Jelenlegi borító:
                <img src="data:image/jpeg;base64,{{ base64_encode($film->film_cover) }}"
                     alt="Film borító" style="max-width:100px;max-height:100px;">
            </small>
        @endif
    </label><br>

    <label>Feliratos:<br>
        <input type="checkbox" name="subtitles" value="1" @checked($film->subtitles)>
    </label><br>

    <label>Időtartam (perc):<br>
        <input type="number" name="duration_minutes" required value="{{ old('duration_minutes', $film->duration_minutes) }}">
    </label><br>

    <button type="submit">Mentés</button>
</form>

<hr>

<form method="post" action="{{ route('films.rate') }}">
    @csrf
    <input type="hidden" name="film_id" value="{{ $film->film_id }}">

    <label style="color:azure">Értékeld a filmet (1–5):</label><br>
    @for ($i = 1; $i <= 5; $i++)
        <label style="color:azure"><input type="radio" name="rating" value="{{ $i }}"> {{ $i }}</label>
    @endfor

    <button type="submit">Küldés</button>
</form>
@endsection
