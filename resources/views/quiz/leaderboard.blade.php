@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="text-center mb-4">🏆 Classement - {{ $quiz->title }}</h2>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Score</th>
            </tr>
        </thead>

        <tbody>
            @foreach($attempts as $index => $attempt)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $attempt->name }}</td>
                    <td>{{ $attempt->score }}/{{ $attempt->total }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection