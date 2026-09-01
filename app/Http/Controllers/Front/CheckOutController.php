<?php

namespace App\Http\Controllers\Front;

use App\Models\DeliveryCity;
use App\Models\DeliveryLocation;
use Illuminate\Http\Request;
use App\Models\DeliveryDistrict;
use App\Http\Controllers\Controller;
use App\Models\DeliveryRegion;
use Gloudemans\Shoppingcart\Facades\Cart;

class CheckOutController extends Controller
{
    public function institution_get_ajax($region_id){
        $delivery = DeliveryDistrict::where('region_id', $region_id)->orderBy('district_name', 'ASC')->get();
        return json_encode($delivery);
    } // End Method 

    public function hall_get_ajax(Request $request, $institution_id){
        $query = DeliveryCity::where('district_id', $institution_id);
        if ($request->has('type') && in_array($request->type, ['resident', 'non-resident'])) {
            $query->where('residence_type', $request->type);
        }
        $delivery = $query->orderBy('city', 'ASC')->get(); 
        return json_encode($delivery);
    }

    public function hall_by_name_ajax(Request $request, $district_name){
        $district = DeliveryDistrict::where('district_name', $district_name)->first();
        if (!$district) {
            return json_encode([]);
        }
        $query = DeliveryCity::where('district_id', $district->id);
        if ($request->has('type') && in_array($request->type, ['resident', 'non-resident'])) {
            $query->where('residence_type', $request->type);
        }
        $delivery = $query->orderBy('city', 'ASC')->get(); 
        return json_encode($delivery);
    }

    public function location_get_ajax($institution_id){
        $delivery = DeliveryLocation::where('district_id', $institution_id)->orderBy('location_name', 'ASC')->get(); 
        return json_encode($delivery);
    }

    public function location_by_name_ajax($district_name){
        $district = DeliveryDistrict::where('district_name', $district_name)->first();
        if (!$district) {
            return json_encode([]);
        }
        $delivery = DeliveryLocation::where('district_id', $district->id)->orderBy('location_name', 'ASC')->get(); 
        return json_encode($delivery);
    }

    public function check_out_store(Request $request){

        $subtotal = (float)str_replace(',', '', Cart::total());
        if (\Illuminate\Support\Facades\Session::has('coupon')) {
            $orderAmount = (float)\Illuminate\Support\Facades\Session::get('coupon')['total_amount'];
        } else {
            $orderAmount = $subtotal;
        }

        $minOrderAmount = \App\Models\SiteSetting::getMinOrderAmount();
        if ($orderAmount < $minOrderAmount) {
            $notification = array(
                'message' => 'Orders below GH¢ ' . number_format($minOrderAmount, 2) . ' are not eligible for delivery.',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        $phoneClean = trim($request->delivery_phone);
        if (!preg_match('/^[0-9]{10}$/', $phoneClean)) {
            $notification = array(
                'message' => 'The phone number must be exactly 10 digits (e.g. 0243036092).',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification)->withInput();
        }

        $data = array();
        $data['delivery_name'] = $request->delivery_name;
        $data['delivery_email'] = $request->delivery_email;
        $data['delivery_phone'] = $phoneClean;

        $region_id = $request->region_id;
        $district_id = $request->district_id;
        $city_id = $request->city_id;

        if (empty($city_id) || $city_id == 0) {
            if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->resident_type === 'non-resident') {
                $custom_residence = $request->city_name ?: \Illuminate\Support\Facades\Auth::user()->hall ?: 'Off Campus';
                
                $deliveryCity = DeliveryCity::where('district_id', $district_id)
                    ->where('city', $custom_residence)
                    ->first();
                    
                if (!$deliveryCity) {
                    $deliveryCity = DeliveryCity::create([
                        'region_id' => $region_id,
                        'district_id' => $district_id,
                        'city' => $custom_residence,
                        'residence_type' => 'non-resident',
                    ]);
                }
                
                $city_id = $deliveryCity->id;
            }
        }
        
        $get_region = DeliveryRegion::where('id', $region_id)->first();
        $get_district = DeliveryDistrict::where('id', $district_id)->first();
        
        $cityName = 'N/A';
        $isLocationType = \Illuminate\Support\Facades\Auth::check() && (
            \Illuminate\Support\Facades\Auth::user()->status_identity === 'non-student' ||
            (\Illuminate\Support\Facades\Auth::user()->status_identity === 'partner' && \Illuminate\Support\Facades\Auth::user()->resident_type === 'location')
        );

        if ($isLocationType) {
            $loc = DeliveryLocation::find($city_id);
            if ($loc) {
                $cityName = $loc->location_name;
            } else {
                $get_city = DeliveryCity::find($city_id);
                $cityName = $get_city ? $get_city->city : ($request->city_name ?: 'N/A');
            }
        } else {
            $get_city = DeliveryCity::find($city_id);
            $cityName = $get_city ? $get_city->city : 'N/A';
        }

        $data['region'] = $get_region ? $get_region->region_name : '';
        $data['district'] = $get_district ? $get_district->district_name : '';
        $data['city'] = $cityName;

        $data['region_id'] = $request->region_id;
        $data['district_id'] = $request->district_id;
        $data['city_id'] = $city_id;

        $data['delivery_address'] = $request->delivery_address;
        $data['notes'] = $request->notes; 

        $isStudent = \Illuminate\Support\Facades\Auth::user()->status_identity === 'student';
        $deliveryFee = \App\Models\SiteSetting::calculateDeliveryFee($orderAmount, $isStudent);
        $cartTotal = $orderAmount + $deliveryFee;

        $deliveryInfo = \App\Models\Order::getDeliveryEstimation();

        return view('front.payment.cash', compact('data', 'cartTotal', 'subtotal', 'deliveryFee', 'deliveryInfo'));
    }
}
