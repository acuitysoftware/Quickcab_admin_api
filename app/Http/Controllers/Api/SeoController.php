<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seo;
use Illuminate\Support\Facades\Validator;
/**
 * @group Seo Management
 *
 * APIs for managing  Seo
 */

class SeoController extends Controller
{
    /** 
     * @bodyParam  slug string required  Example: home/about-us/contact-us/service/gallery/terms-and-conditions/privacy-policy
    * @response  {
        "status": true,
        "message": "Home",
        "data": {
            "id": 1,
            "slug": "home",
            "name": "Home",
            "title": "Luxury Corporate Cars Home",
            "description": "Luxury Corporate Cars Description ",
            "keywords": "Luxury Corporate Cars Keywords "
        }
    }
    */
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "slug" =>  "required|exists:seos,slug",
        ]);

        if ($validator->errors()->has('slug')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('slug')[0]]);
        }

        $seo = Seo::select('id', 'slug', 'name', 'title', 'description','keywords')->where('slug', $request->slug)->first();

        return response()->json([
            'status' => true,
            'message' => $seo->name,
            'data' => $seo,
        ]);
    }
}
