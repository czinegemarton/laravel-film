@extends('layouts.app')

@section('content')
<style>
    h1 { color: azure; }
    label { color: azure; }
</style>
<h1>Új film hozzáadása</h1>

<form method="post" action="{{ route('films.store') }}" enctype="multipart/form-data">
    @csrf

    <label>Cím:<br>
        <input type="text" name="title" value="{{ old('title') }}" required>
    </label><br>

    <label>Év:<br>
        <input type="number" name="release_year" value="{{ old('release_year') }}" required>
    </label><br>

    <label>Leírás:<br>
        <textarea name="description" rows="4">{{ old('description') }}</textarea>
    </label><br>

    <label>Nyelv:<br>
        <select name="language_id" required>
            @foreach ($languages as $lang)
                <option value="{{ $lang->lang_id }}">{{ $lang->language }}</option>
            @endforeach
        </select>
    </label><br>

    <label>Ország:<br>
        <select name="country_id" required>
            @foreach ($countries as $country)
                <option value="{{ $country->country_id }}">{{ $country->country }}</option>
            @endforeach
        </select>
    </label><br>

    <label>Kategória:<br>
        <select name="genre_id" required>
            @foreach ($genres as $genre)
                <option value="{{ $genre->genre_id }}">{{ $genre->name }}</option>
            @endforeach
        </select>
    </label><br>

    <label>Stúdió:<br>
        <select name="studio_id" required>
            @foreach ($studios as $studio)
                <option value="{{ $studio->studio_id }}">{{ $studio->studio }}</option>
            @endforeach
        </select>
    </label><br>

    <label>Feliratos:<br>
        <input type="checkbox" name="subtitles" value="1">
    </label><br>

    <label>Átlagos értékelés:<br>
        <input type="number" step="0.1" min="0" max="10" name="rating_avg" value="0">
    </label><br>

    <label>Időtartam (perc):<br>
        <input type="number" name="duration_minutes" value="{{ old('duration_minutes') }}" required>
    </label><br>

    <label>Színészek:<br>
        <select name="actor_ids[]" multiple size="10">
            @foreach ($people as $person)
                <option value="{{ $person->person_id }}">{{ $person->name }}</option>
            @endforeach
        </select><br>
        <small>Több színész kijelöléséhez tartsd lenyomva a Ctrl billentyűt.</small>
    </label><br>

    <label>Új színészek hozzáadása:<br>
        <input type="text" name="new_actor_names[]" placeholder="Színész neve 1"><br>
        <input type="text" name="new_actor_names[]" placeholder="Színész neve 2"><br>
        <input type="text" name="new_actor_names[]" placeholder="Színész neve 3"><br>
    </label><br>

    <label>Rendezők:<br>
        <select name="director_ids[]" multiple size="5">
            @foreach ($directors as $director)
                <option value="{{ $director->director_id }}">{{ $director->name }}</option>
            @endforeach
        </select><br>
        <small>Több rendező kijelöléséhez tartsd lenyomva a Ctrl billentyűt.</small>
    </label><br>

    <label>Új rendezők hozzáadása:<br>
        <input type="text" name="new_director_names[]" placeholder="Rendező neve 1"><br>
        <input type="text" name="new_director_names[]" placeholder="Rendező neve 2"><br>
        <input type="text" name="new_director_names[]" placeholder="Rendező neve 3"><br>
    </label><br>

    <label>Film borító:<br>
        <input type="file" name="film_cover" accept="image/*">
    </label><br>

    <button type="submit">Mentés</button>
</form>
@endsection
