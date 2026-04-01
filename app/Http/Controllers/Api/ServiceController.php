<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\Validator;
/**
 * @group Service Management
 *
 * APIs for managing  Service
 */
class ServiceController extends Controller
{
    /** 
    * @response  {
        "status": true,
        "message": "Services",
        "data": [
            {
                "id": 1,
                "slug": "corporate-transfers",
                "name": "Corporate Transfers",
                "description": "<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\n",
                "active": 1,
                "image": "service_images/1728888139-8411.png",
                "image_path": "http://localhost/luxurycorporatecars/storage/app/public/service_images/1728888139-8411.png"
            }
        ]
    }
    */
    public function services(Request $request)
    {
        $services = Service::select('id','slug','name','description','active','image')->where('active', 1)->get();

        return response()->json([
            'status' => true,
            'message' => 'Services',
            'data' => $services,
        ]);
    }

    /** 
    * @bodyParam  id string required  Example: 1
    * @response  {
        "status": true,
        "message": "Service Details",
        "data": {
            "id": 1,
            "slug": "corporate-transfers",
            "name": "Corporate Transfers",
            "description": "<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\n",
            "active": 1,
            "image": "service_images/1728888139-8411.png",
            "image_path": "http://localhost/luxurycorporatecars/storage/app/public/service_images/1728888139-8411.png"
        }
    }
    */
    public function serviceDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:services,id",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }

        $service = Service::select('id','slug','name','description','active','image')->where('id', $request->id)->first();

        return response()->json([
            'status' => true,
            'message' => 'Service Details',
            'data' => $service,
        ]);
    }
}
