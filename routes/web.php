<?php

use App\Http\Controllers\AdminTwoFactorController;
use App\Http\Controllers\Affiliate\AffiliateMcqController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\LlcController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\SocialLinkController;
use App\Http\Controllers\UserController;
use App\Mail\AdminTokenMail;
use App\Models\AffiliateVideo;
use App\Models\User;
use App\Models\LoginLog;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\VideoHistoryController;
use App\Http\Controllers\RankController;
use App\Http\Controllers\VideosController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TransectionController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\EarningController;
use App\Http\Controllers\EarningRewardController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FaqAffiliateVideoController;
use App\Http\Controllers\MarketToolController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\Auth\CustomLoginController;


use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\FreelancerController;
use App\Http\Controllers\Affiliate\adminAffiliateModuleController;
use App\Http\Controllers\Affiliate\AffiliateVideoController;
use App\Http\Controllers\Affiliate\AffiliateController;
use App\Http\Controllers\KycVerificationController;





use Illuminate\Support\Facades\Log;

Route::get('/test-email/{email}', function ($email) {
    try {
        $data = ['message' => 'This is a test email sent using SendGrid in Laravel.'];

        Mail::raw($data['message'], function ($message) use ($email) {
            $message->to($email)
                ->subject('Test Email')
                ->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        });
        dd('Email has been sent successfully!');
        return 'Email has been sent successfully!';
    } catch (\Exception $e) {
        dd('Failed to send email.');
        Log::error('Error sending email: ' . $e->getMessage());
        return 'Failed to send email.';
    }
});


Route::get('/login/admin/{hash}', [CustomLoginController::class, 'login_admin_view'])
    ->name('custom.login.admin.view');
Route::post('/custom-login/admin', [CustomLoginController::class, 'login_admin'])->name('custom.login.admin');
Route::post('/custom-login', [CustomLoginController::class, 'login'])->name('custom.login');
Route::get('/direct-login/{user}/{token}', [AdminController::class, 'login'])
    ->name('direct.login')
;



/*
|--------------------------------------------------------------------------
| Web  Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/details', function () {

    return view('details');
})->name('details');

Route::get('/contact', function () {

    return view('support');
})->name('support');

Route::get('/', function () {

    return redirect('home');
})->name('home.page');
Route::get('/.env', function () {
    return redirect('home');
});
Route::get('/login/page', function () {
    return redirect('login');
})->name('login.page');

Route::get('logout', function () {

    if (Auth::check()) {
        session()->forget('direct_login_token');
        Auth::logout();
    }
    return redirect()->route(route: 'std.index')->with('session_expired', 'Your session has expired. Please log in again.');
})->name('logout');





Route::get('/home', [UserController::class, 'std_index'])->name('std.index');
Route::get('/about-us', [UserController::class, 'std_about_us'])->name('about.us');
Route::get('/blog', [UserController::class, 'std_blog'])->name('blog');
Route::get('/single-blog', [UserController::class, 'show'])->name('single.blog');
Route::get('/free-courses', [CourseController::class, 'free_courses'])->name('free.courses');
Route::get('/free-course-video/{id}', [CourseController::class, 'showFreeCourseVideo'])->name('free.course.video');
Route::get('/Legal-proofs', [UserController::class, 'Legal_proof'])->name('Legal.proofs');
Route::get('/courses', [UserController::class, 'premium_course'])->name('premium.course');
Route::get('/single/courses/{id}', [UserController::class, 'single_course'])->name('single.course');
Route::get('/blog/{title}', [BlogController::class, 'show'])->name('blog.show');
// web.php (routes file)
Route::post('blogs/upload-image', [BlogController::class, 'uploadImage'])->name('blogs.upload_image');

Route::get('/refund-policy', [UserController::class, 'refund_policy'])->name('refund.policy');


Route::get('/golden-package', [UserController::class, 'golden_package'])->name('golden.package');
Route::get('/platium-package', [UserController::class, 'platium_package'])->name('platium.package');
Route::get('/contact-us', [UserController::class, 'contact_us'])->name('contact.us');
Route::get('/student-reviews', [UserController::class, 'student_review'])->name('student.review');
Route::get('/student-reviews-show/{id}', [UserController::class, 'student_review_show'])->name('student.review.show');
Route::get('/package/{id}', [PackageController::class, 'single_package'])->name('single.package');

Route::post('/check-coupon', [CouponController::class, 'checkCoupon'])->name('coupons.check');
Route::post('/check-coupon-update', [CouponController::class, 'checkCouponUpdate'])->name('coupons.check.update');
Route::get('/register-by-referral/{referral_code}', [UserController::class, 'register_by_referral'])->name('register.by.referal');
Route::get('/register-by/{referral_code}/{pckg?}', [UserController::class, 'register_by_referral_pckge'])->name('register.by.referal.pckge');

Route::get('/register', [UserController::class, 'register'])->name('user.register');
Route::get('/email/verify/{id}', [UserController::class, 'verifyEmail'])->name('verification.verify')->middleware('signed');

Route::POST('/registeration', [UserController::class, 'registeration'])->name('registeration.submit');
Route::get('/affiliate/veification', [UserController::class, 'affiliate_veification'])->name('affiliate.veification');
Route::get('/affiliate/veification/check', [UserController::class, 'affiliate_veification_check'])->name('affiliate.veification.check');
Route::post('/affiliate/verification/check/ajax', [UserController::class, 'affiliate_verification_check_ajax'])->name('affiliate.verification.check.ajax');

Route::get('/OfficialAccounts/{referral_code?}/{packageid?}', [UserController::class, 'paymennt_link'])->name('paymennt.link');
Route::get('/officialaccounts/{referral_code?}/{packageid?}', [UserController::class, 'paymennt_link'])->name('paymennt.link');


Route::get('/contact/{hashed_code}', [UserController::class, 'my_profile'])->name('my.profile.link');





Route::middleware([

    config('jetstream.auth_session'),
    'verified'
])->group(function () {

    Route::get('/dashboard', function () {
        $user = Auth::user();

        if ($user->role == 1) {
            return redirect()->route('students.management.index');
        } elseif ($user->role == 2) {
            return redirect()->route('students.management.index');
        } elseif ($user->role == 3) {

            return redirect()->route('admin.dashboard');
        } elseif ($user->role == 4) {
            return redirect()->route('payment.paid.withdraw');
        } elseif ($user->role == 0) {
            if ($user->status == 0) {
                Auth::guard('web')->logout(); // Use explicit guard
                return redirect('login')->with('unverify', 'Your account is not active. Please contact support.');


            }
            return redirect()->route('student.single_package_course', ['id' => $user->package_id]);
        } else {

            return view('welcome');
        }

    })->name('dashboard');
});

Route::get('/admin/2fa', [AdminTwoFactorController::class, 'showForm'])->name('admin.2fa');
Route::post('/admin/2fa', [AdminTwoFactorController::class, 'enable2FA'])->name('admin.enable2fa');
Route::post('/disable-google2fa', [AdminTwoFactorController::class, 'disableGoogle2FA'])->name('your.route.to.disable.google2fa');

Route::middleware(['admin'])->prefix('admin')->group(function () {

    Route::prefix('affiliate')->name('affiliate.')->group(function () {
        /**
         * Modules
         */
        Route::get('/modules', [AdminAffiliateModuleController::class, 'index'])->name('modules.index');
        Route::get('/modules/create', [AdminAffiliateModuleController::class, 'create'])->name('modules.create');
        Route::post('/modules', [AdminAffiliateModuleController::class, 'store'])->name('modules.store');
        Route::get('/modules/{module}', [AdminAffiliateModuleController::class, 'show'])->name('modules.show');
        Route::get('/modules/{module}/edit', [AdminAffiliateModuleController::class, 'edit'])->name('modules.edit');
        Route::put('/modules/{module}', [AdminAffiliateModuleController::class, 'update'])->name('modules.update');
        Route::delete('/modules/{module}', [AdminAffiliateModuleController::class, 'destroy'])->name('modules.destroy');

        /**
         * Links
         */
        Route::get('/links', [AffiliateVideoController::class, 'index'])->name('links.index');
        Route::get('/links/create', [AffiliateVideoController::class, 'create'])->name('links.create');
        Route::post('/links', [AffiliateVideoController::class, 'store'])->name('links.store');
        Route::get('/links/{affiliateVideo}', [AffiliateVideoController::class, 'show'])->name('links.show');
        Route::get('/links/{affiliateVideo}/edit', [AffiliateVideoController::class, 'edit'])->name('links.edit');
        Route::put('/links/{affiliateVideo}', [AffiliateVideoController::class, 'update'])->name('links.update');
        Route::patch('/links/{affiliateVideo}', [AffiliateVideoController::class, 'update']);
        Route::delete('/links/{affiliateVideo}', [AffiliateVideoController::class, 'destroy'])->name('links.destroy');

        /**
         * MCQs
         */
        Route::get('/mcqs', [AffiliateMcqController::class, 'index'])->name('mcqs.index');
        Route::get('/mcqs/create', [AffiliateMcqController::class, 'create'])->name('mcqs.create');
        Route::post('/mcqs', [AffiliateMcqController::class, 'store'])->name('mcqs.store');
        Route::get('/mcqs/{mcq}', [AffiliateMcqController::class, 'show'])->name('mcqs.show');
        Route::get('/mcqs/{mcq}/edit', [AffiliateMcqController::class, 'edit'])->name('mcqs.edit');
        Route::put('/mcqs/{mcq}', [AffiliateMcqController::class, 'update'])->name('mcqs.update');
        Route::delete('/mcqs/{mcq}', [AffiliateMcqController::class, 'destroy'])->name('mcqs.destroy');
    });

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/leaderboard', [UserController::class, 'leaderboard'])->name('user.leaderboard');
    Route::get('/team', [UserController::class, 'team'])->name('user.team');
    Route::get('/certificate', [UserController::class, 'certificate'])->name('user.certificate');
    Route::get('/affilate_training', [UserController::class, 'affilate_training'])->name('user.affilate_training');
    Route::get('/faq', [UserController::class, 'faq'])->name('user.faq');
    Route::get('/stdearning', [UserController::class, 'stdearning'])->name('std.earning');
    Route::get('/stdtotalearning', [UserController::class, 'stdtotalearning'])->name('std.total.earning');
    Route::get('/community', [UserController::class, 'community'])->name('user.community');


    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::POST('/update_password', [UserController::class, 'update_password'])->name('update.password');
    Route::get('/update_image', [UserController::class, 'update_image'])->name('image.update');
    Route::get('/commission-graph', [UserController::class, 'commission_graph'])->name('admin.commission.graph');


    //---about video-controller---//
    Route::get('/about/video', [UserController::class, 'aboutvideoindex'])->name('about.video');
    Route::get('/about/video/edit', [UserController::class, 'editaboutvideo'])->name('edit.about.video');

    Route::put('/update-about-video', [UserController::class, 'updateaboutvideo'])->name('update.about.video');

    //---dashboard_images-controller---//
    Route::get('dashboard/images', [UserController::class, 'dashboardimageindex'])->name('dashboard.images.index');
    Route::get('dashboard/images/create', [UserController::class, 'dashboardimagecreate'])->name('dashboard.images.create');
    Route::post('dashboard/images', [UserController::class, 'dashboardimagestore'])->name('dashboard.images.store');
    Route::get('dashboard/images/{dashboardImage}/edit', [UserController::class, 'dashboardimagesedit'])->name('dashboard.images.edit');
    Route::put('dashboard/images/{dashboardImage}', [UserController::class, 'dashboardimagesupdate'])->name('dashboard.images.update');
    Route::delete('dashboard/images/{dashboardImage}', [UserController::class, 'dashboardimagesdestroy'])->name('dashboard.images.destroy');
    //---faq_affiliate_videos-controller---//
    Route::resource('faq_affiliate_videos', FaqAffiliateVideoController::class);


    //---user-controller---//
    Route::resource('users', UserController::class)->names([
        'index' => 'admin.index',
        'show' => 'admin.profile',
        'edit' => 'admin.edit.profile',
        'update' => 'admin.update.profile',
    ]);
    // -----payments---------
    Route::resource('payments', PaymentController::class)->names([
        'index' => 'payment.admin.index',
        'show' => 'payment.admin.show',
        'edit' => 'payment.admin.edit',
        'create' => 'payment.admin.create',
        'store' => 'payment.admin.store',
        'update' => 'payment.admin.update',
        'destroy' => 'payment.admin.delete',

    ]);
    //-----students--controller---//
    Route::resource('students/management', StudentController::class)->names([
        'index' => 'students.management.index',
        'show' => 'students.management.show',
        'edit' => 'students.management.verify',
        'destroy' => 'students.management.delete',
    ]);

    Route::post('/students/{management}/affiliate', [AffiliateController::class, 'toggleAffiliate'])
        ->name('students.management.affiliate.status');


    Route::post('/update-email', [StudentController::class, 'updateEmail'])->name('update.email');

    Route::get('students/search', [StudentController::class, 'searchstudents'])->name('search.students');
    Route::get('/search-paid-users', [UserController::class, 'searchPaidUsers'])->name('search.paid.users');

    //-----packages controller---//
    Route::resource('notifications', NotificationsController::class);
    //-----packages controller---//
    Route::resource('packages', PackageController::class);
    //-----course---controller---///
    // Route::resource('courses', CourseController::class);
    Route::resource('courses', CourseController::class);
    //----videos---controller---//
    Route::resource('videos', VideosController::class);
    //----coupons---controller---///
    Route::resource('coupons', CouponController::class);
    //----FAQ---controller---///
    Route::resource('faq', FaqController::class);
    //////team---controller---///
    Route::resource('team', TeamController::class);
    //////Transaction---controller---///
    Route::resource('transection', TransectionController::class);
    //////EarningRewardController---controller---///
    Route::resource('earning-rewards', EarningRewardController::class);
    Route::get('/claim-rewards', [EarningRewardController::class, 'claimrewardsindex'])->name('admin.claim-rewards.index');
    Route::post('/change-status/{id}', [EarningRewardController::class, 'changeStatus'])->name('change-status');
    Route::get('/payment-request-management', [EarningController::class, 'payment_request_management'])->name('payment.request.withdrawal');
    Route::get('/payment-paid-management', [EarningController::class, 'payment_paid_management'])->name('payment.paid.withdraw');
    Route::get('/admin/payments/paid-payment', [EarningController::class, 'paid_payment_search'])->name('payments.paid-payment');


    //---update--package--controller---//
    Route::get('/package-upgrade/request', [PackageController::class, 'upgrade_request_index'])->name('upgrade.request.index');
    Route::get('/package-upgrade/approved', [PackageController::class, 'upgrade_approved_index'])->name('upgrade.approved.index');
    Route::get('/package-upgrade/request/accept/{id}', [PackageController::class, 'upgrade_request_accept'])->name('upgrade.request.accept');
    Route::delete('/package-upgrade/delete/{id}', [PackageController::class, 'upgrade_request_destroy'])->name('upgrade.request.delete');

    //---rank--controller---//
    Route::get('/rank', [RankController::class, 'index'])->name('rank.index');
    Route::get('/rank/add', [RankController::class, 'create'])->name('rank.create');
    Route::POST('/rank/store', [RankController::class, 'store'])->name('rank.store');
    Route::get('/rank/edit/{id}', [RankController::class, 'edit'])->name('rank.edit');
    Route::PUT('/rank/update/{id}', [RankController::class, 'update'])->name('rank.update');
    Route::delete('/rank/destroy/{id}', [RankController::class, 'destroy'])->name('rank.destroy');

    //---review--controller---//
    Route::get('/review', [ReviewController::class, 'index'])->name('review.index');
    Route::get('/review/add', [ReviewController::class, 'create'])->name('review.create');
    Route::POST('/review/store', [ReviewController::class, 'store'])->name('review.store');
    Route::get('/review/edit/{id}', [ReviewController::class, 'edit'])->name('review.edit');
    Route::PUT('/review/update/{id}', [ReviewController::class, 'update'])->name('review.update');
    Route::delete('/review/destroy/{id}', [ReviewController::class, 'destroy'])->name('review.destroy');


    Route::resource('market_tools', MarketToolController::class);
    Route::resource('blogs', BlogController::class);

    Route::POST('/fetch-graph-data', [UserController::class, 'graphData'])->name('fetch.graph.data');

    Route::resource('questions', QuestionController::class);

    Route::get('/freelancing/approved', [FreelancerController::class, 'freelancing_approved_index'])->name('freelancing.approved');
    Route::get('/freelancing/requested', [FreelancerController::class, 'freelancing_requested_index'])->name('freelancing.requested');
    Route::get('/freelancing/accepted', [FreelancerController::class, 'requested_accepted'])->name('freelancing.accepted');
    Route::put('/freelancing/{id}/reject', [FreelancerController::class, 'requested_rejected'])->name('freelancing.rejected');

    Route::resource('social-links', SocialLinkController::class);
    Route::patch('social-links/{socialLink}/toggle-status', [SocialLinkController::class, 'toggleStatus'])->name('social-links.toggle-status');



    Route::prefix('kyc')->group(function () {
        Route::get('/pending', [KycVerificationController::class, 'pending'])->name('admin.kyc.pending');
        Route::get('/approved', [KycVerificationController::class, 'approved'])->name('admin.kyc.approved');
        Route::get('/rejected', [KycVerificationController::class, 'rejected'])->name('admin.kyc.rejected');
        Route::get('/suspended', [KycVerificationController::class, 'suspended'])->name('admin.kyc.suspended');

        Route::put('/approve/{id}', [KycVerificationController::class, 'approve'])->name('admin.kyc.approve');
        Route::put('/reject/{id}', [KycVerificationController::class, 'reject'])->name('admin.kyc.reject');
        Route::put('/suspend/{id}', [KycVerificationController::class, 'suspend'])->name('admin.kyc.suspend');
    });

});


Route::middleware(['student'])->prefix('student')->group(function () {
    Route::get('/student-profile/kyc', [UserController::class, 'kyc'])->name('student-profile.kyc.view');
    Route::get('/kyc/edit/{user}', [UserController::class, 'kyc_edit'])->name('kyc.edit');

    Route::get('students/search', [StudentController::class, 'searchstudents'])->name('search.std');
    Route::get('Generator-link', [StudentController::class, 'generator_link'])->name('generate.link');
    ///-----Students--Controller---//
    Route::get('/dashboard', function () {
        return view('student.dashboard');
    })->name('student.dashboard');
    Route::resource('students', StudentController::class);
    Route::resource('earnings', EarningController::class);
    //Route::get('/my-affiliate', [StudentController::class 'my_affiliate'])->name('my.affiliate');

    Route::get('/dashboard-new', [UserController::class, 'dashboard2'])->name('student.dashboard2');
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('student.dashboard');
    Route::POST('/user-regions-data', [UserController::class, 'userregionsdata'])->name('user.regions.data');
    Route::get('/leaderboard', [UserController::class, 'leaderboard'])->name('leaderboard');

    Route::get('/Faq', [UserController::class, 'faq'])->name('faq');
    Route::get('/affiliate/trainings', [UserController::class, 'affiliatetraining'])->name('affiliate.training');
    Route::get('/community', [UserController::class, 'community'])->name('community');
    // -----payments---------
    Route::resource('payments', PaymentController::class);
    Route::get('/payments', [PaymentController::class, 'index'])->name('student.payments');
    Route::resource('student-profile', UserController::class);

    Route::post('/update-user-status', [UserController::class, 'updateStatus'])->name('user.updateStatus');

    Route::get('/payment/request', [PaymentController::class, 'payment_request'])->name('payment_request');
    Route::get('/payment/confirm_payment', [PaymentController::class, 'confirm_payment'])->name('user.confirm_payment');
    Route::get('/payment/recieved_payment', [PaymentController::class, 'recieved_payment'])->name('user.recieved_payment');
    Route::get('/passive_pending_payment', [PaymentController::class, 'passive_pending_payment'])->name('user.passive.confirm_payment');
    Route::get('/passive_recieved_payment', [PaymentController::class, 'passive_recieved_payment'])->name('user.passive.recieved_payment');

    Route::get('/my-package', [PackageController::class, 'my_package'])->name('student.package');
    Route::get('my-package/my-course/{id}', [PackageController::class, 'single_package_course'])->name('student.single_package_course');
    Route::get('my-package/my-course/course-video/{id}', [PackageController::class, 'course_video'])->name('student.single_course_video');
    //---user-controller--//
    Route::resource('users', UserController::class);

    //---update--package controller---//
    Route::get('/package-update', [PackageController::class, 'package_update_form'])->name('users.package.upgrade.form');
    Route::POST('/package-update/{id}', [PackageController::class, 'package_update'])->name('package.upgrade');

    //---certificate--controller---//
    Route::get('/certificate/{courseTitle}', [CourseController::class, 'certificate'])->name('certificate');
    Route::get('/download-certificate/{course_id}', [CertificateController::class, 'downloadCertificate'])->name('download.certificate');


    //////EarningRewardController---controller---///
    Route::get('/earning-rewards-std', [EarningRewardController::class, 'stdindex'])->name('earning-rewards.std.index');
    // In routes/web.php
    Route::get('/reward/{id}', [EarningRewardController::class, 'stdshow'])->name('single_reward');

    Route::get('/claim-reward/{earning_reward}', [EarningRewardController::class, 'claim'])->name('earning-rewards.claim');

    Route::get('/claim-rewards', [EarningRewardController::class, 'claimrewardsindexstd'])->name('claim-rewards.index');

    Route::get('/market-tools', [MarketToolController::class, 'index_std'])->name('market_tools.index_std');
    Route::get('/market-tool/{id}', [MarketToolController::class, 'show'])->name('market_tool_link_std');

    Route::get('/Discount', [CouponController::class, 'coupon_code'])->name('users.coupon.code');

    Route::POST('/fetch-graph-data', [UserController::class, 'graphData'])->name('fetch.graph.data');


    Route::post('/notifications/mark-read', [NotificationsController::class, 'markAllAsRead'])->name('std.all.notifications');
    Route::get('/notification/{id}', [NotificationsController::class, 'show'])->name('notification.show');


    // Route::resource('tests', TestController::class);
    Route::get('tests/', [TestController::class, 'index'])->name('tests.index');

    Route::get('tests/{testId}/attempts', [TestController::class, 'indexAttempts'])->name('tests.attempts.index');
    Route::get('tests/{testId}/attempts/create', [TestController::class, 'createAttempt'])->name('tests.attempts.create');
    Route::post('tests/{testId}/attempts', [TestController::class, 'storeAttempt'])->name('tests.attempts.store');
    Route::get('tests/{testId}/attempts/{id}', [TestController::class, 'showAttempt'])->name('tests.attempts.show');
    Route::get('tests/{testId}/attempts/{id}/edit', [TestController::class, 'editAttempt'])->name('tests.attempts.edit');
    Route::put('tests/{testId}/attempts/{id}', [TestController::class, 'updateAttempt'])->name('tests.attempts.update');
    Route::delete('tests/{testId}/attempts/{id}', [TestController::class, 'destroyAttempt'])->name('tests.attempts.destroy');


    Route::post('/submit-test', [TestController::class, 'submit_test'])->name('submit.test');
    Route::get('/test/{id}/result', [TestController::class, 'reviewReport'])->name('test.review');

    Route::post('/test/start', [TestController::class, 'test_start'])->name('tests.start');
    Route::get('/std/tests/start/{test_id}', [TestController::class, 'std_test_start'])->name('std.tests.start');



    Route::resource('video-histories', VideoHistoryController::class);
    Route::post('/video-history', [VideoHistoryController::class, 'store'])->name('video-history.store');

    Route::resource('Freelancing', FreelancerController::class);

    Route::post('/verify-email', [UserController::class, 'sendVerificationEmail'])->name('verify.email');
    Route::post('/send-verification-link', [UserController::class, 'sendVerificationLink'])->name('send.verification.link');

    Route::get('/card', [CardController::class, 'show'])->name('std.card.show');
    Route::get('/get-earnings', [EarningController::class, 'getEarnings'])->name('get-earnings');


    Route::get('/affiliates', [AffiliateController::class, 'index'])->name('affiliates.index');
    Route::get('/affiliates/create', action: [AffiliateController::class, 'create'])->name('affiliates.create');
    Route::post('/affiliates', [AffiliateController::class, 'store'])->name('affiliates.store');
    Route::get('/affiliates/{affiliate}/edit', [AffiliateController::class, 'edit'])->name('affiliates.edit');
    Route::put('/affiliates/{affiliate}', [AffiliateController::class, 'update'])->name('affiliates.update');
    Route::delete('/affiliates/{affiliate}', [AffiliateController::class, 'destroy'])->name('affiliates.destroy');

    Route::post('/affiliate/submit-test', [AffiliateController::class, 'submitTest'])->name('affiliate.submit-test');
    Route::post('/set-modal-viewed', [UserController::class, 'setModalViewed'])
        ->name('set.modal.viewed');

    Route::post('/kyc/store/{user}', [KycVerificationController::class, 'store'])->name('kyc.store');
    Route::put('/kyc/update/{kyc}', [KycVerificationController::class, 'update'])->name('kyc.update');
});

Route::get('/oldemail/verify/{id}/{token}', [UserController::class, 'old_email_verify'])
    ->name('verification.oldemail.verify');

Route::get('/email/verify/new/{id}/{email}/{token}', [UserController::class, 'verifyNewEmail'])
    ->name('verification.newemail.verify');



Route::get('/cc', function () {
    // Clearing views, cache, routes, and configuration
    $exitCodeViewClear = Artisan::call('view:clear');
    $exitCodeCacheClear = Artisan::call('cache:clear');
    $exitCodeRouteClear = Artisan::call('route:clear');
    $exitCodeConfigClear = Artisan::call('config:clear');
});


use Illuminate\Http\Request;
use Jenssegers\Agent\Agent;
use Illuminate\Support\Facades\Http;

Route::post('/save-location', function (Request $request) {
    if (auth()->check()) {
        $agent = new Agent();
        $agent->setUserAgent($request->header('User-Agent'));

        $platform = $agent->platform();
        $platformVersion = $agent->version($platform);

        $browser = $agent->browser();
        $browserVersion = $agent->version($browser);

        Log::info('Request Lat:', [$request->latitude]);
        Log::info('Request Lon:', [$request->longitude]);

        $locationData = Http::withHeaders([
            'User-Agent' => 'MyLaravelApp/1.0 (contact@example.com)'
        ])->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'json',
                    'lat' => $request->latitude,
                    'lon' => $request->longitude,
                ])->json();

        // Log the response
        Log::info('LocationData: ' . json_encode($locationData));
        LoginLog::create([
            'user_id' => auth()->id(),
            'ip_address' => $request->ip(),
            'device' => $agent->device(),
            'platform' => $platform . ' ' . $platformVersion,
            'browser' => $browser . ' ' . $browserVersion,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'address_data' => json_encode($locationData),
            'logged_in_at' => now(),
        ]);
    }

    return response()->json(['status' => 'success']);
});
