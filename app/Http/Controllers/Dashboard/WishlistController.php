<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use DB;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function getWishlist()
{
    $userId = auth()->id(); // Get the logged-in user ID

    // Fetch wishlist data with ratings
    $wishlistItems = DB::table('wishlists')
        ->join('products', 'wishlists.w_product_id', '=', 'products.id')
        ->leftJoin('ratings', 'products.id', '=', 'ratings.product_id')
        ->where('wishlists.user_id', $userId)
        ->select(
            'wishlists.id as wishlist_id',
            'products.id',
            'products.product_name',
            'products.product_description',
            'products.product_thumbnail_image',
            'products.product_regular_price',
            'products.product_discount_price',
            'products.product_stock',
            'products.product_status',
            DB::raw('AVG(ratings.rating) as average_rating'),
            DB::raw('COUNT(ratings.id) as total_reviews')
        )
        ->groupBy(
            'wishlists.id',
            'products.id',
            'products.product_name',
            'products.product_description',
            'products.product_thumbnail_image',
            'products.product_regular_price',
            'products.product_discount_price',
            'products.product_stock',
            'products.product_status'
        )
        ->paginate(10);

    return view('front.dashboard.wishlist', compact('wishlistItems'));
}



    public function removeWishlistItem($id)
    {
        $wishlist = Wishlist::findOrFail($id);
        $wishlist->delete();

        return response()->json(['message' => 'Artikel erfolgreich entfernt']);
    }

}
