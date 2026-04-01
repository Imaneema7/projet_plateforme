@extends('layouts.app')

@section('title', $category->name_fr)

@section('content')

    <a href="{{ route('categories.index') }}" class="btn edit">← Retour</a>

    <h2 class="title">{{ $category->name_fr }}</h2>
    <h4 style="color:#888;">{{ $category->name_en }}</h4>

    <table>
        <tr>
            <th>Slug FR</th>
            <td>{{ $category->slug_fr }}</td>
        </tr>
        <tr>
            <th>Slug EN</th>
            <td>{{ $category->slug_en }}</td>
        </tr>
        <tr>
            <th>Formations</th>
            <td>{{ $category->formations->count() }}</td>
        </tr>
    </table>

@endsection