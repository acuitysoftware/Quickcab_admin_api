<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cms;
use Illuminate\Support\Facades\Validator;
/**
 * @group Cms Management
 *
 * APIs for managing  Cms
 */
class CmsController extends Controller
{
    /** 
    * @response  {
    "status": true,
    "message": "Driver Terms Policy",
    "data": {
        "id": 3,
        "slug": "terms-and-policy",
        "description": "<p>kjhkdfdf</p>\n"
    }
}
    */
    public function termPolicy(Request $request)
    {
        $cms = Cms::select('id','slug','description')->where('slug', 'terms-and-policy')->first();

        return response()->json([
            'status' => true,
            'message' => 'Driver Terms Policy',
            'data' => $cms,
        ]);
    }
    /** 
    * @response  {
    "status": true,
    "message": "User Terms Policy",
    "data": {
        "id": 3,
        "slug": "terms-and-policy",
        "description_2": "<p>drgdg</p>\n"
    }
}
    */
    public function userTermPolicy(Request $request)
    {
        $cms = Cms::select('id','slug','description_2')->where('slug', 'terms-and-policy')->first();

        return response()->json([
            'status' => true,
            'message' => 'User Terms Policy',
            'data' => $cms,
        ]);
    }
}
