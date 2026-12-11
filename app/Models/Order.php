<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'region_id',
        'district_id',
        'city_id',
        'name',
        'email',
        'phone',
        'adress',
        'post_code',
        'notes',
        'payment_type',
        'payment_method',
        'transaction_id',
        'currency',
        'amount',
        'order_number',
        'invoice_no',
        'order_date',
        'order_month',
        'order_year',
        'confirmed_date',
        'processing_date',
        'picked_date',
        'shipped_date',
        'delivered_date',
        'cancel_date',
        'return_date',
        'return_reason',
        'return_order',
        'status',
        'estimated_delivery_date',
        'delivery_proximity',
    ];

    /**
     * Estimate delivery day and proximity.
     * Dynamic delivery days and cutoff time configured in SiteSetting.
     */
    public static function getDeliveryEstimation($time = null)
    {
        if (!$time) {
            $time = \Carbon\Carbon::now();
        } else {
            $time = \Carbon\Carbon::parse($time);
        }

        $dayOfWeek = (int)$time->format('N'); // 1 = Monday, ..., 7 = Sunday
        $hour = (int)$time->format('G'); // 0-23
        $minute = (int)$time->format('i');

        $deliveryDays = \App\Models\SiteSetting::getDeliveryDays();
        list($cutoffHour, $cutoffMinute) = \App\Models\SiteSetting::getDeliveryCutoffTime();

        $isQueued = false;
        $deliveryDate = null;
        
        // Check if today is a delivery day
        $isDeliveryDay = in_array($dayOfWeek, $deliveryDays);
        
        if ($isDeliveryDay) {
            // If it's a delivery day, is it before cutoff time?
            if ($hour < $cutoffHour || ($hour == $cutoffHour && $minute <= $cutoffMinute)) {
                // Can be delivered today
                $deliveryDate = $time->copy();
                $isQueued = false;
            } else {
                // Past cutoff time on a delivery day. Queue for the NEXT delivery day.
                $isQueued = true;
                $deliveryDate = self::findNextDeliveryDay($time, $deliveryDays);
            }
        } else {
            // Not a delivery day. Scheduled for the next delivery day.
            $deliveryDate = self::findNextDeliveryDay($time, $deliveryDays);
            $isQueued = true;
        }

        // Proximity calculation: number of days from $time's date to $deliveryDate's date
        // diffInDays will return 0 if they are on the same day.
        $proximity = (int) $time->startOfDay()->diffInDays($deliveryDate->startOfDay(), false);

        return [
            'is_delivery_day' => $isDeliveryDay,
            'is_past_cutoff' => $isDeliveryDay && ($hour > $cutoffHour || ($hour == $cutoffHour && $minute > $cutoffMinute)),
            'next_delivery_date' => $deliveryDate->format('Y-m-d'),
            'next_delivery_date_formatted' => $deliveryDate->format('l, d F Y'),
            'proximity_days' => $proximity,
            'is_queued' => $isQueued
        ];
    }

    public static function findNextDeliveryDay($time, $deliveryDays = null)
    {
        if (!$deliveryDays) {
            $deliveryDays = \App\Models\SiteSetting::getDeliveryDays();
        }
        // Start checking from the next day
        $temp = $time->copy()->addDay();
        while (true) {
            $dayOfWeek = (int)$temp->format('N');
            if (in_array($dayOfWeek, $deliveryDays)) {
                return $temp;
            }
            $temp->addDay();
        }
    }

    public function region(){
        return $this->belongsTo(DeliveryRegion::class, 'region_id','id');
    }

     public function district(){
        return $this->belongsTo(DeliveryDistrict::class, 'district_id','id');
    }

     public function city(){
        return $this->belongsTo(DeliveryCity::class, 'city_id','id');
    }

    public function location(){
        return $this->belongsTo(DeliveryLocation::class, 'city_id', 'id');
    }

    public function getDeliveryPlaceNameAttribute(){
        if ($this->user && $this->user->status_identity === 'non-student') {
            $loc = DeliveryLocation::find($this->city_id);
            if ($loc) {
                return $loc->location_name;
            }
            if ($this->user->location) {
                return $this->user->location;
            }
            if ($this->user->hall) {
                return $this->user->hall;
            }
        }
        return $this->city ? $this->city->city : ($this->user && $this->user->location ? $this->user->location : 'N/A');
    }

    public function getDeliveryPlaceTypeAttribute(){
        if ($this->user && $this->user->status_identity === 'non-student') {
            return 'Location';
        }
        return 'Hall';
    }

     public function user(){
        return $this->belongsTo(User::class, 'user_id','id');
    }

    public function orderItems(){
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }

    public function testimonial(){
        return $this->hasOne(OrderTestimonial::class, 'order_id', 'id');
    }
}
