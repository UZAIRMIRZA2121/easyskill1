<?php

namespace App\Http\Controllers;

use App\Mail\UserNotificationMail;
use App\Models\Earning;
use App\Models\Skillsider_payment_method;
use App\Models\Transection;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Mail;
use App\Models\Notification; // Make sure to import your custom Notification model
use App\Models\KycVerification;

class EarningController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $missingFields = [];

        // Check each field and add to missing fields array if null
        if (is_null(Auth::user()->id_card_name))
            $missingFields[] = 'ID Card Name';
        if (is_null(Auth::user()->id_card_number))
            $missingFields[] = 'ID Card Number';
        if (is_null(Auth::user()->gender))
            $missingFields[] = 'Gender';
        if (is_null(Auth::user()->address))
            $missingFields[] = 'Address';
        if (is_null(Auth::user()->city))
            $missingFields[] = 'City';
        if (is_null(Auth::user()->pin_code))
            $missingFields[] = 'Post Code';
        if (is_null(Auth::user()->dob))
            $missingFields[] = 'Date of Birth';
        if (is_null(Auth::user()->state))
            $missingFields[] = 'State';

        if (empty($missingFields)) {

            $earnings = Earning::with('user')->where('user_id', Auth::user()->id)->get();
            $un_paid_amount = Earning::where('user_id', Auth::user()->id)->where('status', 0)->sum('amount');
            $un_paids = Earning::where('user_id', Auth::user()->id)->where('status', 0)->get();

            $transections = Transection::where('user_id', Auth::user()->id)->where('status', 1)->get();
            $transaction_requested = Transection::where('user_id', Auth::user()->id)->where('status', 0)->get();

            $transectionCount = Transection::where('user_id', Auth::user()->id)
                ->where('status', 1)->sum('amount');
            $requested_amount = Earning::where('user_id', Auth::user()->id)->where('status', 2)->sum('amount');
            $requests = Earning::where('user_id', Auth::user()->id)->where('status', 2)->get();

            $latestTransaction = Transection::where('user_id', Auth::user()->id)
                ->select('created_at')
                ->latest()
                ->first();


            $currentDate = now()->format('Y-m-d');

            if ($latestTransaction) {
                $requests_date = optional($latestTransaction)->created_at->format('Y-m-d');
                return view('admin.earning.index', compact('earnings', 'un_paid_amount', 'un_paids', 'requested_amount', 'requests', 'transections', 'transectionCount', 'requests_date', 'currentDate'));
            } else {
                $requests_date = '2022-10-14';
                return view('admin.earning.index', compact('earnings', 'un_paid_amount', 'un_paids', 'requested_amount', 'requests', 'transections', 'transectionCount', 'requests_date', 'currentDate'));
            }
        } else {
            // Some fields are missing, redirect back with an error message
            $missingFieldsString = implode(', ', $missingFields);
            return redirect()->route('users.edit', ['user' => Auth::user()->id])->withErrors(['msg' => 'Please Complete Your Profile: ' . $missingFieldsString]);
        }


    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Earning $earning)
    {




    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Earning  $earning
     * @return \Illuminate\Http\Response
     */
    public function show(Earning $earning)
    {
        dd(2);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Earning  $earning
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $std_id = $id;
        $payment_method = Skillsider_payment_method::where('user_id', Auth::user()->id)->where('status', 'active')->first();
        if (!$payment_method) {
            return redirect()->route('student.payments')->with('error', 'Please add your payment method first!');
        }

        $earnings = Earning::with('user')
            ->where('status', 0)
            ->where('user_id', Auth::user()->id)
            ->sum('amount');

        $recieved_earnings = Transection::where('status', 1)
            ->where('user_id', Auth::user()->id)
            ->sum('amount');

        return view('admin.earning.withdarw', compact('std_id', 'earnings', 'recieved_earnings', 'payment_method'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Earning  $earning
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // ✅ Calculate total earnings first
        $totalEarnings = Earning::where('status', 0)
            ->where('user_id', Auth::user()->id)
            ->sum('amount');

        // ✅ Validate withdraw amount
        $request->validate([
            'withdraw_amount' => 'required|numeric|min:1|max:' . $totalEarnings,
        ]);

        // ✅ Check affiliate status
        if (Auth::user()->is_affiliate == 0 || Auth::user()->is_affiliate == 2) {
            return redirect()->back()->with('error', 'You are not an affiliate person.');
        }

        // ✅ Check KYC status
        $kyc = KycVerification::where('user_id', Auth::user()->id)->first();
        if (!$kyc || $kyc->status !== 'active') {
            return redirect()->back()->with('error', 'Please complete your KYC verification first.');
        }

        // ✅ Check if user is verified
        if (Auth::user()->status != 1) {
            return redirect()->route('earnings.index')->with('error', 'You are not verified yet.');
        }

        // ✅ Withdraw amount
        $withdrawAmount = $request->withdraw_amount;

        // ✅ Update the earnings records for the given amount
        $remainingAmount = $withdrawAmount;
        $earnings = Earning::where('status', 0)
            ->where('user_id', Auth::user()->id)
            ->orderBy('id')
            ->get();

        foreach ($earnings as $earning) {
            if ($remainingAmount <= 0)
                break;

            if ($earning->amount <= $remainingAmount) {
                $earning->update(['status' => 2]);
                $remainingAmount -= $earning->amount;
            } else {
                // اگر earning کا amount withdraw amount سے زیادہ ہو تو partial handle کریں
                $earning->update([
                    'amount' => $earning->amount - $remainingAmount
                ]);

                Earning::create([
                    'user_id' => Auth::user()->id,
                    'amount' => $remainingAmount,
                    'status' => 2,
                ]);

                $remainingAmount = 0;
            }
        }

        // ✅ Delete any old pending transaction
        $oldTransection = Transection::where('user_id', Auth::user()->id)
            ->where('status', 0)
            ->orderBy('created_at', 'desc')
            ->first();
        if ($oldTransection) {
            $oldTransection->delete();
        }

        // ✅ Create new transaction record
        Transection::create([
            'user_id' => Auth::user()->id,
            'amount' => $withdrawAmount,
            'created_at' => Carbon::now(),
        ]);

        // ✅ Email notification
        $formattedAmount = number_format($withdrawAmount, 0);
        $email = Auth::user()->email;
        $first_name = Auth::user()->first_name;
        $subject = "Withdrawal Request Sent Successfully";
        $messageData = [
            'name' => $first_name,
            'amount' => $formattedAmount,
        ];
        Mail::to($email)->send(new UserNotificationMail($subject, $messageData, 'emails.withdrawal-request-sent'));

        // ✅ System notification
        $notification = Notification::create([
            'title' => 'Withdrawal Request Sent Successfully.',
            'message' => 'Dear ' . $first_name . ', your withdrawal request for Rs ' . $formattedAmount . ' has been received and will be processed within 72 hours.',
            'created_by' => null,
        ]);
        $notification->users()->attach(Auth::user()->id, ['is_read' => 0]);

        return redirect()->route('earnings.index')->with('success', 'Withdrawal request has been sent successfully.');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Earning  $earning
     * @return \Illuminate\Http\Response
     */
    public function destroy(Earning $earning)
    {
        //
    }
    public function payment_request_management()
    {

        $payment_method = Skillsider_payment_method::where('user_id', Auth::user()->id)
            ->select('bank', 'account_number', 'account_name')

            ->first();

        $requests = Transection::with('user')->where('status', 0)->orderBy('created_at', 'desc')->get();



        return view('admin.payments.payment-requested', compact('payment_method', 'requests'));
    }
    public function payment_paid_management()
    {


        $paids = Transection::where('status', 1)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.payments.payment-paid', compact('paids'));
    }

    public function paid_payment_search(Request $request)
    {

        // Query transactions with status = 1 (paid)
        $query = Transection::where('status', 1)->orderBy('created_at', 'desc');

        // If an email search filter is applied
        if ($request->has('email') && !empty($request->email)) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('email', 'like', '%' . $request->email . '%');
            });
        }

        // Paginate results (20 per page)
        $paids = $query->paginate(20);

        return view('admin.payments.payment-paid', compact('paids'));
    }


    public function getEarnings(Request $request)
    {
        // Get the period from the request
        $period = $request->input('period');

        // Get earnings based on the selected period
        $earnings = 0;

        // Logic for different periods
        switch ($period) {
            case 'today':
                $earnings = $this->getEarningsForToday();
                break;

            case '7days':
                $earnings = $this->getEarningsForLast7Days();
                break;

            case '30days':
                $earnings = $this->getEarningsForLast30Days();
                break;

            default:
                return response()->json(['error' => 'Invalid period'], 400);
        }

        // Return earnings as JSON response
        return response()->json(['earnings' => $earnings]);
    }

    // Helper methods to fetch earnings for different periods
    private function getEarningsForToday()
    {
        // Get today's earnings from the database (example)
        $todayearnings = Earning::where('user_id', Auth::user()->id)
            ->whereDate('created_at', Carbon::today())
            ->sum('amount');  // Sum of the 'amount' column for today
        return $todayearnings;  // Return the sum for today
    }

    private function getEarningsForLast7Days()
    {
        // Get earnings for the last 7 days from the database (example)
        $last7DaysEarnings = Earning::where('user_id', Auth::user()->id)
            ->whereBetween('created_at', [Carbon::now()->subDays(7), Carbon::now()])
            ->sum('amount');  // Sum of the 'amount' column for the last 7 days
        return $last7DaysEarnings;  // Return the sum for the last 7 days
    }

    private function getEarningsForLast30Days()
    {
        // Get earnings for the last 30 days from the database (example)
        $last30DaysEarnings = Earning::where('user_id', Auth::user()->id)
            ->whereBetween('created_at', [Carbon::now()->subDays(30), Carbon::now()])
            ->sum('amount');  // Sum of the 'amount' column for the last 30 days
        return $last30DaysEarnings;  // Return the sum for the last 30 days
    }

}