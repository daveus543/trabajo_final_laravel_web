<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use App\Models\Review;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    use AuthorizesRequests;

    public function store(Request $request, Perfume $perfume)
    {
        $request->validate([
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'required|string',
            'duration'   => 'required|integer|min:1',
            'projection' => 'required|in:leve,moderado,intenso',
        ]);

        $projectionValues = ['leve' => 1, 'moderado' => 2, 'intenso' => 3];

        Review::create([
            'user_id'          => auth()->id(),
            'perfume_id'       => $perfume->id,
            'rating'           => $request->rating,
            'comment'          => $request->comment,
            'duration'         => $request->duration,
            'projection'       => $request->projection,
            'projection_value' => $projectionValues[$request->projection]
        ]);

        return redirect()->back()->with('success', '¡Reseña publicada con éxito!');
    }

    public function edit(Review $review)
    {
        $this->authorize('update', $review);
        return view('reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        $this->authorize('update', $review);

        $request->validate([
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'required|string',
            'duration'   => 'required|integer|min:1',
            'projection' => 'required|in:leve,moderado,intenso',
        ]);

        $projectionValues = ['leve' => 1, 'moderado' => 2, 'intenso' => 3];

        $review->update([
            'rating'           => $request->rating,
            'comment'          => $request->comment,
            'duration'         => $request->duration,
            'projection'       => $request->projection,
            'projection_value' => $projectionValues[$request->projection]
        ]);

        return redirect()->route('catalog.show', $review->perfume_id)->with('success', 'Reseña actualizada.');
    }

    public function destroy(Review $review)
    {
        $this->authorize('delete', $review);
        $review->delete();
        return redirect()->back()->with('success', 'Reseña eliminada.');
    }
}