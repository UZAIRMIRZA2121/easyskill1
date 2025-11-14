<?php

namespace App\Http\Controllers;
use App\Models\Coupon;
use App\Models\Packages;
use App\Models\CouponDetails;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use \App\Models\CouponDetail;
use Log;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $coupons = Coupon::all();

        foreach ($coupons as $coupon) {
            $packageData = json_decode($coupon->pck_id, true); // true = decode as associative array

            if (is_array($packageData)) {
                $packageIds = array_keys($packageData); // Get the package IDs (keys)

                $packages = packages::whereIn('id', $packageIds)->get();

                // Attach discounted price to each package
                foreach ($packages as $package) {
                    $package->discounted_price = $packageData[$package->id] ?? null;
                }

                $coupon->packages = $packages;
            } else {
                $coupon->packages = collect(); // Empty collection if no data
            }
        }

        return view('admin.coupen.index', compact('coupons'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $all_packages = Packages::all();
        return view("admin.coupen.add-coupen", compact('all_packages'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {
        // 1. Validate basic fields
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:coupons,code',
            'percentage' => 'required|numeric|min:0|max:100',
            'start_date' => 'nullable|date|before_or_equal:end_date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'all_packages' => 'required|array|min:1',
            'all_packages.*' => 'required|string',
            'discounted_amount' => 'required|array',
            'amount' => 'nullable|array',
            'is_update' => 'nullable|boolean', // added validation
        ]);

        // 2. Prepare packages and their discounted prices
        $pckIdWithDiscounts = [];

        foreach ($validatedData['all_packages'] as $packageJson) {
            $package = json_decode($packageJson, true);

            if (isset($package['id'])) {
                $packageId = $package['id'];
                $discountedAmount = $request->input('discounted_amount.' . $packageId);

                if (is_numeric($discountedAmount)) {
                    $pckIdWithDiscounts[$packageId] = $discountedAmount;
                }
            }
        }

        // 3. Create the main Coupon
        $coupon = Coupon::create([
            'name' => $validatedData['name'],
            'code' => $validatedData['code'],
            'percentage' => $validatedData['percentage'],
            'start_time' => $validatedData['start_date'],
            'end_time' => $validatedData['end_date'],
            'pck_id' => json_encode($pckIdWithDiscounts),
            'is_update' => $request->input('is_update', 0), // added here
        ]);

        // 4. Conditionally create CouponDetails only if NOT an update
  
            if (!empty($validatedData['amount'])) {
                foreach ($validatedData['amount'] as $sellerId => $buyers) {
                    if (is_array($buyers) && array_key_exists($sellerId, $pckIdWithDiscounts)) {
                        foreach ($buyers as $buyerId => $price) {
                            if (is_numeric($price)) {
                                CouponDetail::create([
                                    'coupon_id' => $coupon->id,
                                    'package_id' => $sellerId,
                                    'buyer_package_id' => $buyerId,
                                    'price' => $price,
                                ]);
                            }
                        }
                    }
                }
            }
        

        return redirect()->route('coupons.index')->with('success', 'Coupon and package details added successfully.');
    }




    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($id)
    {
        $coupon = Coupon::findOrFail($id);

        $newStatus = $coupon->status == 0 ? 1 : 0;

        $coupon->update(['status' => $newStatus]);

        $message = $newStatus == 1 ? 'Coupon Activated.' : 'Coupon Deactivated.';

        return redirect()->route('coupons.index')->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $coupon_del = Coupon::where('id', $id)->delete();
        if ($coupon_del) {
            return redirect()->back()->with('success', 'Coupon deleted successfully');
        }
        return redirect()->back()->with('error', 'Something is went wrong');
    }
    // CouponController.php

    public function checkCoupon(Request $request)
    {
        try {
            // Get the seller user based on referral_code or current user's referral_by
            $sellerUser = User::where('referral_code', $request->referral_code)->first()
                ?? User::where('referral_by', Auth::user()->referral_by)->first();

            if (!$sellerUser) {
                return response()->json(['error' => 'Seller user not found'], 404);
            }

            // Determine coupon query based on isUpdate flag
            $couponQuery = Coupon::where('code', $request->coupon_code)->where('status' ,  1);

            if (isset($request->isUpdate) && $request->isUpdate == 1) {
                $couponQuery->where('is_update', 1);
            }

            if (!isset($request->isUpdate)) {
                $couponQuery->where('is_update', 0);
            }





            $coupon = $couponQuery->first();

            if (!$coupon) {
                Log::info('Coupon not found for user: ' . $sellerUser->id . ', code: ' . $request->coupon_code);
                return response()->json(['exists' => false]);
            }

            Log::info('Coupon found for user: ' . $sellerUser->id . ', coupon ID: ' . $coupon->id);

            // Get relevant coupon details
            $couponDetails = CouponDetail::where('coupon_id', $coupon->id)
                ->where('package_id', $sellerUser->package_id)
                ->get();

            return response()->json([
                'exists' => true,
                'coupon' => $coupon,
                'coupon_details' => $couponDetails
            ]);
        } catch (\Exception $e) {
            Log::error('Error checking coupon: ' . $e->getMessage());
            return response()->json([
                'error' => 'An error occurred while checking the coupon.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function checkCouponUpdate(Request $request)
    {
        try {
     

            // Determine coupon query based on isUpdate flag
            $couponQuery = Coupon::where('code', $request->coupon_code)->where('status' ,  1);

            if (isset($request->isUpdate) && $request->isUpdate == 1) {
                $couponQuery->where('is_update', 1);
            }

            if (!isset($request->isUpdate)) {
                $couponQuery->where('is_update', 0);
            }





            $coupon = $couponQuery->first();

            if (!$coupon) {
            
                return response()->json(['exists' => false]);
            }

            Log::info('coupon ID: ' . $coupon->id);

            // Get relevant coupon details
            $couponDetails = CouponDetail::where('coupon_id', $coupon->id)
                ->where('package_id', Auth::user()->package_id)
                ->get();
            Log::info('couponDetails ID: ' . $couponDetails);

            return response()->json([
                'exists' => true,
                'coupon' => $coupon,
                'coupon_details' => $couponDetails
            ]);
        } catch (\Exception $e) {
            Log::error('Error checking coupon: ' . $e->getMessage());
            return response()->json([
                'error' => 'An error occurred while checking the coupon.',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function coupon_code()
    {
        $coupons = Coupon::where('status', '=', 1)->get();

        foreach ($coupons as $coupon) {
            $packageData = json_decode($coupon->pck_id, true); // Get associative array like ["1" => "67"]
            $packageIds = array_keys($packageData);

            $packages = packages::whereIn('id', $packageIds)->get();

            foreach ($packages as $package) {
                $package->custom_price = $packageData[$package->id] ?? null; // custom coupon price
            }

            $coupon->packages = $packages;
        }

        return view("admin.students.coupon_code", compact("coupons"));
    }

}
