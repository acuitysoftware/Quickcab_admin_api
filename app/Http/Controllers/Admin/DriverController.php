<?php

namespace App\Http\Controllers\Admin;

use DB;
use App\Models\User;
use App\Models\Car;
use App\Models\DriverLocationTrack;
use App\Models\DrivingLicence;
use App\Http\Controllers\Controller;
use App\Models\CarCategory;
use App\Models\DriverLastLocation;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $data['title'] = "Driver List";
        $data['create_url'] = route('drivers.create');
        return view('admin.driver.driver-list', $data);
    }
    public function driverReviews()
    {
        $data['title'] = "Driver Review List";
        return view('admin.driver.driver-review-list', $data);
    }
    public function driverLoginList()
    {
        $data['title'] = "Driver Online/Offline Status";
        $data['back_url'] = route('drivers.index');
        return view('admin.driver.driver-login-list', $data);
    }
    public function driverTracking()
    {
        $data['title'] = "Driver Tracking";
        $data['back_url'] = route('drivers.index');
        $drivers = DriverLastLocation::with('driver.car')->where('status', 1)->get();
        $count = 0;
        $locations = [];
        if (count($drivers) > 0) {
            foreach ($drivers as $key => $item) {
                if (isset($item->driver->car)) {

                    $category = CarCategory::find($item->driver->car->car_category_id);
                    $locations[$count] =
                        [
                            "position" => [
                                "lat" => (float)$item->latitude,
                                "lng" => (float)$item->longitude,
                            ],
                            "name" => $item->driver->name,
                            "email" => $item->driver->email,
                            "phone" => $item->driver->phone,
                            "image" => $item->driver->image_path,
                            "category_image" => $category->thumbnail,
                            "registration_no" => $item->driver->car->registration_no
                        ];
                    $count += 1;
                }
            }
        }
        $data['locations'] = $locations;
        //dd($locations);
        //$data['locations'] = json_encode($locations);
        return view('admin.driver.driver-tracking-list', $data);
    }
    public function getVehicles()
    {
        $data['title'] = "Driver Tracking";
        $data['back_url'] = route('drivers.index');
        $drivers = DriverLastLocation::with('driver.car')->where('status', 1)->get();
        $count = 0;
        $locations = [];
        if (count($drivers) > 0) {
            foreach ($drivers as $key => $item) {
                if (isset($item->driver->car)) {

                    $category = CarCategory::find($item->driver->car->car_category_id);
                    $locations[$count] =
                        [
                            "position" => [
                                "lat" => (float)$item->latitude,
                                "lng" => (float)$item->longitude,
                            ],
                            "id" => $item->driver->id,
                            "lat" => (float)$item->latitude,
                            "lng" => (float)$item->longitude,
                            "name" => $item->driver->name,
                            "email" => $item->driver->email,
                            "phone" => $item->driver->phone,
                            "image" => $item->driver->image_path,
                            "category_image" => $category->thumbnail,
                            "registration_no" => $item->driver->car->registration_no
                        ];
                    $count += 1;
                }
            }
        }
        $data['locations'] = $locations;
        //dd($locations);
        //$data['locations'] = json_encode($locations);
        return response()->json($locations);
    }
    public function edit($id)
    {
        $data['title'] = "Edit Driver";
        $data['driver'] = User::role('DRIVER')->find($id);
        $data['back_url'] = route('drivers.index');
        return view('admin.driver.driver-create-edit', $data);
    }
    public function carList($id)
    {
        $data['title'] = "Driver Car List";
        $data['driver'] = User::role('DRIVER')->find($id);
        $data['back_url'] = route('drivers.index');
        return view('admin.driver.driver-car-list', $data);
    }

    public function licenceList($id)
    {
        $data['title'] = "Driver License List";
        $data['driver'] = User::role('DRIVER')->find($id);
        $data['back_url'] = route('drivers.index');
        return view('admin.driver.driver-licence-list', $data);
    }
    public function licenceEdit($driver_id, $id)
    {
        $data['title'] = "Driver License Edit";
        $data['driver'] = User::role('DRIVER')->find($driver_id);
        $data['licence'] = DrivingLicence::find($id);
        $data['back_url'] = route('drivers.licence.index', ['driver' => $data['driver']->id]);
        if ($data['licence'])
            return view('admin.driver.driver-licence-edit', $data);
        else
            return redirect()->route('drivers.index');
    }
    public function carEdit($driver_id, $id)
    {
        $data['title'] = "Driver Car Edit";
        $data['driver'] = User::role('DRIVER')->find($driver_id);
        $data['car'] = Car::find($id);
        $data['back_url'] = route('drivers.cars.index', ['driver' => $data['driver']->id]);
        if ($data['car'])
            return view('admin.driver.driver-car-edit', $data);
        else
            return redirect()->route('drivers.index');
    }
}
