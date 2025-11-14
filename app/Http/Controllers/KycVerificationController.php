<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KycVerification;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class KycVerificationController extends Controller
{
    public function store(Request $request, User $user)
    {
        $data = $this->validateKyc($request);

        // ✅ Handle file upload with unique name
        if ($request->hasFile('id_card_front')) {
            $data['id_card_front'] = $this->uploadFile($request->file('id_card_front'));
        }
        if ($request->hasFile('id_card_back')) {
            $data['id_card_back'] = $this->uploadFile($request->file('id_card_back'));
        }

        $data['user_id'] = $user->id;
        KycVerification::create($data);

        return back()->with('success', 'KYC created successfully!');
    }

    public function update(Request $request, KycVerification $kyc)
    {
        $data = $this->validateKyc($request);

        // ✅ Replace front image if new file uploaded
        if ($request->hasFile('id_card_front')) {
            // Delete old file if exists
            if ($kyc->id_card_front && Storage::disk('public')->exists($kyc->id_card_front)) {
                Storage::disk('public')->delete($kyc->id_card_front);
            }
            $data['id_card_front'] = $this->uploadFile($request->file('id_card_front'));
        }

        // ✅ Replace back image if new file uploaded
        if ($request->hasFile('id_card_back')) {
            if ($kyc->id_card_back && Storage::disk('public')->exists($kyc->id_card_back)) {
                Storage::disk('public')->delete($kyc->id_card_back);
            }
            $data['id_card_back'] = $this->uploadFile($request->file('id_card_back'));
        }

        $kyc->update($data);

        return back()->with('success', 'KYC updated successfully!');
    }

    /**
     * ✅ Validate KYC data
     */
    private function validateKyc(Request $request)
    {
        return $request->validate([
            'id_card_name' => 'required|string|max:255',
            'id_card_number' => 'required|string|max:50',
            'dob' => 'required|date',
            'gender' => 'required|string|in:male,female',
            'city' => 'required|string|max:255',
            'pin_code' => 'required|string|max:20',
            'state' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'id_card_front' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'id_card_back' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    }

    /**
     * 📸 Upload file with unique name using microtime
     */
    private function uploadFile($file)
    {
        $ext = $file->getClientOriginalExtension();
        $uniqueName = microtime(true) . '_' . uniqid() . '.' . $ext;
        return $file->storeAs('id_cards', $uniqueName, 'public');
    }
    public function pending()
    {
        $kycVerifications = KycVerification::where('status', 'pending')
            ->with('user')
            ->latest()
            ->get();
        return view('admin.kyc.index', compact('kycVerifications'));
    }

    public function approved()
    {
        $kycVerifications = KycVerification::where('status', 'active')
            ->with('user')
            ->latest()
            ->get();
        return view('admin.kyc.index', compact('kycVerifications'));
    }

    public function rejected()
    {
        $kycVerifications = KycVerification::where('status', 'suspended')
            ->with('user')
            ->latest()
            ->get();
        return view('admin.kyc.index', compact('kycVerifications'));
    }

    public function approve($id)
    {
        $kyc = KycVerification::findOrFail($id);
        $kyc->update([
            'status' => 'active',
            'note' => null,
        ]);
        return back()->with('success', 'KYC approved successfully.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'note' => 'required|string|max:500'
        ]);

        $kyc = KycVerification::findOrFail($id);
        $kyc->update(attributes: [
            'status' => 'suspended',
            'note' => $request->note,
        ]);

        return back()->with('error', 'KYC rejected successfully.');
    }

    public function suspend($id)
    {
        $kyc = KycVerification::findOrFail($id);
        $kyc->update(['status' => 'suspended']);
        return back()->with('warning', 'KYC suspended.');
    }

}
