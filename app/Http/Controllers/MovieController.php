<?php
namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    public function indexPublic(Request $request)
    {
        $q = $request->input('q');
        $categoryId = $request->input('category_id');
        $year = $request->input('year');
        $sort = $request->input('sort', 'new');

        $query = Movie::query()->with('category');

        $query->when(
            $q,
            fn($qr) =>
            $qr->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            })
        );

        $query->when(
            $categoryId,
            fn($qr) =>
            $qr->where('category_id', $categoryId)
        );

        $query->when(
            $year,
            fn($qr) =>
            $qr->whereYear('release_date', $year)
        );

        $query->when($sort, function ($qr) use ($sort) {
            return match ($sort) {
                'old' => $qr->orderBy('release_date', 'asc'),
                'az' => $qr->orderBy('title', 'asc'),
                'za' => $qr->orderBy('title', 'desc'),
                'popular' => $qr->orderBy('duration', 'desc'),
                default => $qr->orderBy('release_date', 'desc'),
            };
        });

        $movies = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get(['id', 'name']);

        return view('movie.public_index', compact('movies', 'categories', 'q', 'categoryId', 'year', 'sort'));
    }

    public function index()
    {
        $movies = Movie::with('category')->orderByDesc('id')->paginate(10);
        return view('movie.index', compact('movies'));
    }

    public function show($id)
    {
        $movie = Movie::findOrFail($id);
        return view('movie.show', compact('movie'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get(['id', 'name']);
        return view('movie.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_date' => 'nullable|date',
            'duration' => 'nullable|integer',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster_url'] = '/storage/' . $path;
        }

        Movie::create($validated);

        return redirect()->route('admin.movies')->with('success', 'Thêm phim thành công!');
    }

    public function edit($id)
    {
        $movie = Movie::findOrFail($id);
        $categories = Category::orderBy('name')->get(['id', 'name']);
        return view('movie.form', compact('movie', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_date' => 'nullable|date',
            'duration' => 'nullable|integer',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $movie = Movie::findOrFail($id);

        if ($request->hasFile('poster')) {
            if (!empty($movie->poster_url) && str_starts_with($movie->poster_url, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $movie->poster_url);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster_url'] = '/storage/' . $path;
        }

        $movie->update($validated);

        return redirect()->route('admin.movies')->with('success', 'Cập nhật phim thành công!');
    }

    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);

        if (!empty($movie->poster_url) && str_starts_with($movie->poster_url, '/storage/')) {
            $oldPath = str_replace('/storage/', '', $movie->poster_url);
            Storage::disk('public')->delete($oldPath);
        }

        $movie->delete();

        return redirect()->route('admin.movies')->with('success', 'Xóa phim thành công!');
    }
}
