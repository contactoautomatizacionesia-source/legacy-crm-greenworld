<?php

namespace App\Http\Controllers;

use App\Models\Calendar;

use Illuminate\Http\Request;


class CalendarController extends Controller
{
    /**
     * Get index promotions calendar
     */
    public function index() {
        $data = [];
        $data["festivos"] = Calendar::orderBy('fecha', 'desc')->get();

        return view('calendar.calendar', $data);
    }

    public function json() {
        $calendars = [
            "data" => Calendar::orderBy('fecha', 'desc')->get()
        ];

        return json_encode($calendars);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        // xdebug_break();

        $cal = new Calendar();
        $cal::where('id', '=', $request->id)->delete();

        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // xdebug_break();

        $calendar = new Calendar();
        $calendar->fecha = date("Y-m-d H:i:s", strtotime($request->fecha));
        $calendar->concepto = $request->concepto;
        $calendar->save();

        return back();
    }

}
