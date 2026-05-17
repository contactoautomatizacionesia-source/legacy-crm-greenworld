<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $code = $request->name;
        $coupons = Coupon::latest()
            ->where('code', 'LIKE', "%$code%")
            ->orderBy('id', 'desc')
            ->paginate(8);

        return view('coupons.index', [
            'coupons' => $coupons,
        ]);
    }

    /**
     * Json a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function json(Request $request)
    {
        $code = $request->name;

        $coupons = Coupon::latest()
            ->where('code', 'LIKE', "%$code%")
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'data' => json_decode($coupons, true),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('coupons.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $coupon = new Coupon;
        $coupon->code = $request->code;
        $coupon->name = $request->name;
        $coupon->discount_type = $request->discount_type;
        $coupon->global_use = $request->global_use;
        $coupon->amount = $request->amount;
        $coupon->individual_use = $request->individual_use;
        $coupon->exclude_sale_items = $request->exclude_sale_items;
        $coupon->minimum_amount = $request->minimum_amount;
        $coupon->end_date = $request->end_date;
        $coupon->estado = $request->estado;
        $coupon->save();

        return redirect()->route('coupons.edit', $coupon);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */
    public function edit(Coupon $coupon)
    {
        return view('coupons.edit', [
            'coupon' => $coupon
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Coupon $coupon)
    {
        $coupon->update([
            'code' => $request->code,
            'name' => $request->name,
            'discount_type' => $request->discount_type,
            'global_use' => $request->global_use,
            'amount' => $request->amount,
            'individual_use' => $request->individual_use,
            'exclude_sale_items' => $request->exclude_sale_items,
            'minimum_amount' => $request->minimum_amount,
            'end_date' => $request->end_date,
            'estado' => $request->estado,
        ]);

        return redirect()->route('coupons.edit', $coupon);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */
    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return back();
    }

    /**
     * Apply voucher.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function apply_voucher(Request $request)
    {
        $coupon = Coupon::where("code", $request->code)
            ->where("end_date", ">", date("Y-m-d"))
            ->first();

        if (isset($coupon)) {
            if ($coupon->individual_use) {
                if (isset($coupon->global_use)) {
                    if ($coupon->global_use > 0) {
                        $coupon = null;
                    } else {
                        $coupon->update(["global_use" => 1,]);
                    }
                } else {
                    $coupon->update(["global_use" => 1,]);
                }
            } else {
                if (isset($coupon->global_use)) {
                    $coupon->update(["global_use" => ($coupon->global_use + 1),]);
                } else {
                    $coupon->update(["global_use" => 1,]);
                }
            }
        }

        return response()->json($coupon);
    }

    public function applyCoupon(Request $request)
    {
        Log::info($request->all());
        $userId = $request->input('user_id');
        $sessionId = $request->input('session_id');

        $coupon = Coupon::where('code', $request->input('code'))
            ->where(function ($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>', now());
            })
            ->where('estado', 'Activo')
            ->first();

        if (!$coupon) {
            return response()->json(['message' => 'Cupón no válido, expirado o inactivo.'], 404);
        }

        // Determinar el identificador para el uso del cupón
        $usageQuery = CouponUsage::where('coupon_id', $coupon->id);

        if ($userId > 0) {
            $usageQuery->where('user_id', $userId);
        } elseif ($sessionId) {
            $usageQuery->where('session_id', $sessionId);
        } else {
            return response()->json(['message' => 'No se pudo identificar al usuario o sesión.'], 422);
        }

        if ($coupon->individual_use) {
            $alreadyUsed = $usageQuery->exists();
            if ($alreadyUsed) {
                return response()->json(['message' => 'Este cupón ya fue utilizado.'], 422);
            }
        }

        // Registrar el uso
        CouponUsage::create([
            'coupon_id' => $coupon->id,
            'user_id' => $userId,
            'session_id' => $sessionId,
        ]);

        // Retornar datos necesarios para el frontend
        return response()->json([
            'message' => 'Cupón aplicado correctamente.',
            'coupon_id' => $coupon->id,
            'discount_type' => $coupon->discount_type,
            'amount' => $coupon->amount,
            'code' => $coupon->code,
            'name' => $coupon->name,
            'end_date' => $coupon->end_date,
            // Agrega aquí otros campos si los necesitas en el frontend
        ]);
    }

    /**
     * Retorna todos los cupones de tipo percent y estado activo (API).
     *
     * @return \Illuminate\Http\Response
     */
    public function apiActivePercentDiscounts()
    {
        $coupons = Coupon::where('discount_type', 'percent')
            ->where('estado', 'activo')
            ->get();

        return response()->json($coupons);
    }

    /**
     * Get coupon by ID.
     *
     * @return \Illuminate\Http\Response
     */
    public function getCoupon($id)
    {
        $coupon = Coupon::where("id", $id)->first();
        if (!$coupon) return response()->json(['message' => 'Cupón no encontrado.'], 404);

        return response()->json($coupon);
    }

}
