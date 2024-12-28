<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Auth;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function showRatings()
    {
        $userId = Auth::id();
        $ratings = \DB::table('ratings')->where('user_id', $userId)->get();

        return view('front.dashboard.rating.index', compact('ratings'));
    }

    public function edit($id)
    {
        $d_id = decrypt($id);
        $rating = Rating::findOrFail($d_id);
        return view('front.dashboard.rating.edit', compact('rating'));
    }

    // Update function
    public function update(Request $request, $id)
    {
        $request->validate([
            'review' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        // Decrypt the ID
        $d_id = decrypt($id);

        // Fetch the Rating record
        $rating = Rating::findOrFail($d_id);

        // Update review and rating
        $rating->update([
            'review' => $request->review,
            'rating' => $request->rating,
        ]);

        // Handle image upload (if any)
        if ($request->hasFile('image')) {
            $uploadedImages = [];
            foreach ($request->file('image') as $image) {
                $path = 'images/rating/images/';
                $fileName = uniqid() . '-' . $image->getClientOriginalName();

                // Save file to the specified path
                $image->move(public_path($path), $fileName);

                $uploadedImages[] = $fileName;
            }

            // Encode uploaded images as JSON
            $rating->rating_image = json_encode($uploadedImages);
            $rating->save();
        }

        return redirect()->route('customer.ratings.index')->with('success', 'Review updated successfully.');
    }


    // Delete function
    public function destroy($id)
    {
        $d_id = decrypt($id);
        $rating = Rating::findOrFail($d_id);
        $rating->delete();

        return redirect()->route('customer.ratings.index')->with('success', 'Review deleted successfully.');
    }
}
