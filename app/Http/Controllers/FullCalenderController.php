<?php

namespace App\Http\Controllers;

use App\Models\ShippingPromotion;
use App\Models\Event;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FullCalenderController extends Controller
{
    /**
    * Write code on Method
    *
    * @return response()
    */
    public function index(Request $request)
    {
        if($request->ajax()) {
            $event = Event::whereDate('start', '>=', $request->start)
                ->whereDate('end',   '<=', $request->end)
                ->get(['id', 'title', 'start', 'end']);

            $data = ShippingPromotion::orderBy('scheduled_date', 'desc')
                ->select('id', 'subject as title', 'scheduled_date as start', 'scheduled_date as end')
                ->whereDate('scheduled_date', '>=', $request->start)
                ->whereDate('scheduled_date', '<=', $request->end)
                ->where('status_brevo', 1)
                ->get();

            return response()->json($data);
        }

        return view('shipping_promotions.programming');
    }
 
    /**
     * Write code on Method
     *
     * @return response()
     */
    public function ajax(Request $request) //: JsonResponse
    {
        switch ($request->type) {
            case 'add':
                $event = Event::create([
                    'title' => $request->title,
                    'start' => $request->start,
                    'end' => $request->end,
                ]);
    
                return response()->json($event);
                break;
    
            case 'update':
                $event = Event::find($request->id)->update([
                    'title' => $request->title,
                    'start' => $request->start,
                    'end' => $request->end,
                ]);
    
                return response()->json($event);
                break;
    
            case 'delete':
                $event = Event::find($request->id)->delete();
    
                return response()->json($event);
                break;
                
            default:
                # code...
                break;
        }
    }   

}
