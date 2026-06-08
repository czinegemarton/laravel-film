@extends('layouts.app')

@section('content')
<h1 style="color:azure">Filmek listája</h1>

<form method="get" action="{{ route('films.index') }}">
    <input type="text" name="actor" placeholder="Színész" value="{{ request('actor') }}">
    <input type="text" name="studio" placeholder="Stúdió" value="{{ request('studio') }}">
    <input type="text" name="genre" placeholder="Kategória" value="{{ request('genre') }}">
    <button type="submit">Szűrés</button>
    <a href="{{ route('films.index') }}" class="button">Szűrő törlése</a>
</form>

<table border="1" cellpadding="2" cellspacing="8" style="border-collapse: collapse; background-color: #ff3d3dff;">
    <tr>
        <th>Cím</th><th>Év</th><th>Stúdió</th><th>Kategória</th><th>Nyelv</th><th>Ország</th>
        <th>Felirat</th><th>Átlag Értékelés</th><th>Leírás</th><th>Időtartam (perc)</th>
        <th>Színészek</th><th>Rendező</th><th>Borító</th><th>Műveletek</th>
    </tr>
    @foreach ($films as $film)
    <tr>
        <td>{{ $film->title }}</td>
        <td>{{ $film->release_year }}</td>
        <td>{{ $film->studio->studio ?? '' }}</td>
        <td>{{ $film->genre->name ?? '' }}</td>
        <td>{{ $film->language->language ?? '' }}</td>
        <td>{{ $film->country->country ?? '' }}</td>
        <td>{{ $film->subtitles ? 'Igen' : 'Nem' }}</td>
        <td>
            @if ($film->rating_avg)
                {{ number_format($film->rating_avg, 1) }} ⭐
            @else
                Nincs értékelés
            @endif
        </td>
        <td>{{ $film->description }}</td>
        <td>{{ $film->duration_minutes }}</td>
        <td>{{ $film->actors->pluck('name')->implode(', ') }}</td>
        <td>{{ $film->directors->pluck('name')->implode(', ') }}</td>
        <td>
            @if (!empty($film->film_cover))
                <img src="data:image/jpeg;base64,{{ base64_encode($film->film_cover) }}"
                     alt="Film borító"
                     style="max-width:100px;max-height:100px;border:2px solid #ddd;border-radius:5px;">
            @else
                Nincs borító
            @endif
        </td>
        <td>
            <a href="{{ route('films.edit', ['id' => $film->film_id]) }}">Szerkeszt</a> |
            <a href="{{ route('films.delete', ['id' => $film->film_id]) }}">Töröl</a>
        </td>
    </tr>
    @endforeach
</table>
@endsection
