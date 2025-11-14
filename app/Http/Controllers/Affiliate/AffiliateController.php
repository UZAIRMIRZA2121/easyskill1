<?php

namespace App\Http\Controllers\Affiliate;

use App\Models\Affiliate;
use App\Models\AffiliateMcq;
use App\Models\Module;
use App\Models\AffiliateVideo;
use App\Models\AffiliateTestReport;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;   // ✅ Correct
use Illuminate\Support\Facades\Auth;

class AffiliateController extends Controller
{
    public function index()
    {
        // ✅ 1. Check if the affiliate account is suspended
        $user = Auth::user();
        if ($user && $user->is_affiliate == 2) {

            return redirect()
                ->route('student.single_package_course', ['id' => $user->package_id ?? 1])
                ->with('error', 'Your affiliate account has been suspended by the admin.');
        }

        // ✅ Last passed test for current user
        $lastPassedTest = AffiliateTestReport::where('user_id', Auth::id())
            ->where('status', 'Pass')
            ->latest()
            ->first();

        $modules = Module::orderBy('order', 'asc')->get();

        // اگر lastPassedTest نہیں ہے تو module_id = 1 use کرو
        $currentModuleId = $lastPassedTest ? $lastPassedTest->module_id + 1 : 1;

        // ✅ Check if this module actually exists
        $moduleExists = Module::where('id', $currentModuleId)->exists();

        if (!$moduleExists) {
            $user = Auth::user();

            // ✅ Mark user as Affiliate
            if ($user->is_affiliate == 0) {
                $user->update([
                    'is_affiliate' => 1,
                ]);
            }

            // ✅ All test reports for this user (ordered by module_id)
            $allReports = AffiliateTestReport::where('user_id', $user->id)
                ->orderBy('module_id', 'asc')
                ->get();

            return view('admin.students.affiliates.congratulations', compact('user', 'allReports'));
        }


        // ✅ If module exists → load its data
        $affiliateVideos = AffiliateVideo::where('module_id', $currentModuleId)
            ->orderBy('order', 'asc')
            ->get();

        $affiliateMcqs = AffiliateMcq::where('module_id', $currentModuleId)
            ->inRandomOrder()
            ->limit(10)
            ->get();

        return view('admin.students.affiliates.index', compact(
            'modules',
            'affiliateVideos',
            'affiliateMcqs',
            'lastPassedTest'
        ));
    }


    public function submitTest(Request $request)
    {
        // ✅ 1. Check if the affiliate account is suspended
        $user = Auth::user();

        if ($user && $user->is_affiliate == 2) {
            dd(123);
            return redirect()
                ->route('affiliates.index')
                ->with('error', 'Your affiliate account has been suspended by the admin.');
        }

        // ✅ 2. Validate the request
        $request->validate([
            'answers' => 'required|array',
        ]);

        $answers = $request->input('answers', []);

        // ✅ 3. Get only questions that belong to this test
        $questionIds = array_keys($answers);
        $questions = AffiliateMcq::whereIn('id', $questionIds)->get();

        $totalQuestions = $questions->count();
        $correctAnswers = 0;
        $testId = null;

        // ✅ 4. Calculate correct answers
        foreach ($questions as $question) {
            $givenAnswer = $answers[$question->id] ?? null;

            if ($givenAnswer && strtoupper(trim($givenAnswer)) === strtoupper(trim($question->correct_option))) {
                $correctAnswers++;
            }

            $testId = $question->module_id;
        }

        // ✅ 5. Calculate score
        $score = $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * 100 : 0;
        $passed = $score >= 70;
        $status = $passed ? 'Pass' : 'Fail';

        // ✅ 6. Save report
        AffiliateTestReport::create([
            'user_id' => Auth::id(),
            'module_id' => $testId,
            'total_questions' => $totalQuestions,
            'correct_answers' => $correctAnswers,
            'score' => round($score, 2),
            'status' => $status,
        ]);

        // ✅ 7. Redirect based on result
        if ($passed) {
            return redirect()
                ->route('affiliates.index')
                ->with('success', '🎉 Congratulations! You passed the test with a score of ' . round($score, 2) . '%');
        }

        return redirect()
            ->back()
            ->with('result', [
                'score' => round($score, 2),
                'correct' => $correctAnswers,
                'total' => $totalQuestions,
                'status' => $status,
            ]);
    }

    public function toggleAffiliate(Request $request, $management)
    {
        $student = User::findOrFail($management);

        if ($student->is_affiliate == 0) {
            // Not passed test
            return redirect()->back()->with('error', 'This student did not pass the test and cannot be made an affiliate.');
        }

        // Toggle active/deactive
        if ($student->is_affiliate == 2) {
            $student->is_affiliate = 1; // Activate
            $message = 'Affiliate Activated';
        } else {
            $student->is_affiliate = 2; // Deactivate
            $message = 'Affiliate Deactivated';
        }

        $student->save();

        return redirect()->back()->with('success', $message);
    }

    public function create()
    {

    }

    public function store(Request $request)
    {
        //
    }

    public function show(Affiliate $affiliate)
    {
        //
    }

    public function edit(Affiliate $affiliate)
    {
        //
    }

    public function update(Request $request, Affiliate $affiliate)
    {
        //
    }

    public function destroy(Affiliate $affiliate)
    {
        //
    }
}
