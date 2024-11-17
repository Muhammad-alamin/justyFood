<?php
use App\Model\Cart;
use App\Model\Category;
use Illuminate\Support\Facades\Session;

function cart(){
    $session_id = \Illuminate\Support\Facades\Session::get('session_id');
    $cartItem = Cart::where('session_id',$session_id)->sum('pro_quantity');

    return $cartItem;
}

if (!function_exists('mainNavCategories')){
    function mainNavCategories(){
        $categories = Category::limit(11)->get();
        return $categories;
    }
}

if (!function_exists('deleteItem')){
    function deleteItem($id){
        $session_id = Session::get('session_id');
        $cartData = Cart::where(['id' => $id,'session_id'=>$session_id])->delete();
        return $cartData;
    }
}


if (!function_exists('get_categories')) {
    function get_categories()
    {
        return Cache::remember('categories', 60, function() {
            return DB::table('categories')->get();
        });
    }
}

if (!function_exists('get_brands')) {
    function get_brands()
    {
        return Cache::remember('brands', 60, function() {
            return DB::table('brands')->get();
        });
    }
}

if (!function_exists('get_child_sub_categories')) {
    function get_child_sub_categories()
    {
        return Cache::remember('child_sub_categories', 60, function() {
            $childSubCats = DB::table('child_sub_categories')->get();
            return $childSubCats->groupBy('parent_category_id');
        });
    }
}



