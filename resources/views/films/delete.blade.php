@extends('layouts.app')

@section('content')
<style>
    h1, li, p { color: azure; }
</style>
<h1>Film törlése</h1>

<p>Biztosan törölni szeretnéd a következő filmet?</p>

<ul>
    <li><strong>Cím:</strong> {{ $film->title }}</li>
    <li><strong>Év:</strong> {{ $film->release_year }}</li>
    <li><strong>Leírás:</strong> {{ $film->description }}</li>
    <li><strong>Időtartam:</strong> {{ $film->duration_minutes }} perc</li>
    <li><strong>Átlagos értékelés:</strong> {{ $film->rating_avg }}/10</li>
    <li><strong>Feliratos:</strong> {{ $film->subtitles ? 'Igen' : 'Nem' }}</li>
    <li><strong>Nyelv:</strong> {{ $film->language->language ?? '' }}</li>
    <li><strong>Ország:</strong> {{ $film->country->country ?? '' }}</li>
    <li><strong>Kategória:</strong> {{ $film->genre->name ?? '' }}</li>
    <li><strong>Stúdió:</strong> {{ $film->studio->studio ?? '' }}</li>
    <li><strong>Rendező(k):</strong> {{ $film->directors->pluck('name')->implode(', ') }}</li>
    <li><strong>Színészek:</strong> {{ $film->actors->pluck('name')->implode(', ') }}</li>
    @if (!empty($film->film_cover))
        <li><strong>Film borító:</strong>
            <img src="data:image/jpeg;base64,{{ base64_encode($film->film_cover) }}"
                 alt="Film borító" style="max-width:200px;max-height:200px;">
        </li>
    @endif
</ul>

<form method="post" action="{{ route('films.destroy', ['id' => $film->film_id]) }}">
    @csrf
    @method('DELETE')
    <button type="submit">Igen, törlés</button>
    <a href="{{ route('films.index') }}" class="button">Mégsem</a>
</form>
@endsection
