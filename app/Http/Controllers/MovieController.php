<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MovieController extends Controller
{
    
    public function index(){
        $movies = Movie::all();
        return view('movie.index', compact('movies'));
    }

    public function __construct(){
        $this->middleware('auth')->except('index');
    }

    public function movieList(){
    $movies = Movie::all();    
    return view('movie.movies', ['movies'=>$movies]);
}

// public function movieDetail($id){
//     foreach ($this->movies as $movie) {
//         if($id == $movie['id']){
//             return view('movie.movie-detail', ['movie'=>$movie]);
//         }
            
//     }
// }

public function create(){
    return view('movie.create'); 
}

public function store(MovieRequest $request){
    $movie = Movie::create([
        'title'=>$request->title,
        'director'=>$request->director,
        'year'=>$request->year,
        'plot'=>$request->plot,
        'img'=>$request->file('img')->store('public/images')
    ]);

    return redirect()->route('homepage')->with('successMessage', 'Hai inserito correttamente il tuo film!');

}

public function show(Movie $movie){
    return view('movie.show', compact('movie'));

}

public function edit(Movie $movie){
    return view('movie.edit', compact('movie'));

}

public function update(MovieEditRequest $request, Movie $movie){
    if ($movie->user_id == Auth::user()->id) {
    $movie->update([
        'title'=>$request->title,
        'director'=>$request->director,
        'year'=>$request->year,
        'plot'=>$request->plot,
    ]);
    if($request->img){
        $request->validate([
                'img' => 'image'
        ]);
        $movie->update([
            $movie->img = $request->file('img')->store('public/images')
        ]);
    }
    return redirect()->route('homepage')->with('successMessage', 'Hai modificato correttamente il tuo film!');
}
}

public function destroy(Movie $movie){
    $movie->delete();
    return redirect()->route('homepage')->with('successMessage', 'Hai eliminato correttamente il tuo film!');
}
}