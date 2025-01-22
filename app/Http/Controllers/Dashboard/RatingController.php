<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Auth;
use DB;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function customerFeedback()
    {
        // Get the authenticated vendor's ID
        $vendorId = Auth::id();

        // Fetch ratings for the vendor's products
        $ratings = DB::table('ratings')
            ->join('products', 'ratings.product_id', '=', 'products.id')
            ->select(
                'products.id as product_id',
                'products.product_name',
                DB::raw('AVG(ratings.rating) as average_rating'),
                DB::raw('COUNT(ratings.id) as total_ratings'),
                DB::raw('GROUP_CONCAT(ratings.review SEPARATOR "|") as reviews') // Optional: to group reviews for display
            )
            ->where('products.vendor_id', $vendorId)
            ->groupBy('products.id', 'products.product_name')
            ->get();

        // Pass data to the view
        return view('front.dashboard.rating.customerFeedback', compact('ratings'));
    }


    public function getProductRatingsDetails($id)
    {
        $productId = decrypt($id);

        // Fetch average rating, total ratings, and total reviews
        $averageRating = Rating::where('product_id', $productId)->avg('rating');
        $totalRatings = Rating::where('product_id', $productId)->count();
        $totalReviews = Rating::where('product_id', $productId)->whereNotNull('review')->count();

        // Calculate rating breakdown percentages
        $ratingBreakdown = [];
        for ($stars = 1; $stars <= 5; $stars++) {
            $count = Rating::where('product_id', $productId)->where('rating', $stars)->count();
            $percentage = $totalRatings > 0 ? ($count / $totalRatings) * 100 : 0;
            $ratingBreakdown[$stars] = round($percentage, 1);
        }

        // Fetch all reviews for the product
        $ratings = Rating::with('users')
            ->where('product_id', $productId)
            ->orderBy('created_at', 'desc')
            ->get();

        // Return data to view
        return view('front.dashboard.rating.customerFeedbackDetails', [
            'averageRating' => $averageRating ?? 0,
            'totalRatings' => $totalRatings,
            'totalReviews' => $totalReviews,
            'ratingBreakdown' => $ratingBreakdown,
            'ratings' => $ratings,
        ]);
    }



    public function yourFeedback()
    {
        $userId = Auth::id();
        $ratings = \DB::table('ratings')->where('user_id', $userId)->get();

        return view('front.dashboard.rating.yourFeedback', compact('ratings'));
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
                $image->move($path, $fileName);

                $uploadedImages[] = $fileName;
            }

            // Encode uploaded images as JSON
            $rating->rating_image = json_encode($uploadedImages);
            $rating->save();
        }

        return redirect()->route('your.ratings.index')->with('success', 'Bewertung erfolgreich aktualisiert.');
    }


    // Delete function
    public function destroy($id)
    {
        $d_id = decrypt($id);
        $rating = Rating::findOrFail($d_id);
        $rating->delete();

        return redirect()->route('your.ratings.index')->with('success', 'Bewertung erfolgreich gelöscht.');
    }
}
