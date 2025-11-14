<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->

<head>
    <base href="../../../">
    <title>skillsider</title>

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="canonical" href="https://preview.keenthemes.com/metronic8" />
    <link rel="shortcut icon" href="assets/images/logo.png" />
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Global Stylesheets Bundle(used by all pages)-->
    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
    <!--end::Global Stylesheets Bundle-->
    <style>
        .box-shadow {
            box-shadow: 10px 10px;
        }
    </style>
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body" class="bg-body">
    <!--begin::Main-->
    <!--begin::Root-->
    <div class="d-flex flex-column flex-root">
        <!--begin::Authentication - Sign-up -->
        <div class="d-flex flex-column flex-lg-row flex-column-fluid">

            <!--begin::Body-->
            <div class="d-flex flex-column flex-lg-row-fluid py-10">
                <!--begin::Content-->
                <div class="d-flex flex-center flex-column flex-column-fluid">
                    <!--begin::Wrapper-->
                    <div class="w-lg-800px py-5 px-10 py-lg-5 pb-lg-10 px-lg-15 mx-auto card">
                        <!--begin::Form-->

                        <!--begin::Heading-->
                        <div class=" text-center">
                            <!--begin::Logo-->
                            <a href="#" class="py-9 mx-5">
                                <img alt="Logo" src="{{ asset('assets/images/logo.png') }}" class="h-70px" />
                            </a>
                            <!--end::Logo-->
                            <!--begin::Title-->
                            <h1 class="text-dark mb-3">Payments Details</h1>
                            <!--end::Title-->
                            <!--begin::Link-->
                            <!--<div class="text-gray-400 fw-bold fs-4">Already have an account?-->
                            <!--    <a href="{{ route('login') }}" class="link-primary fw-bolder">Sign in here</a> -->
                            <!--</div>-->
                            <!--end::Link-->


                        </div>
                        <div class="  alert-success py-4 h1 text-center">
                            Weclome to skillsider.pk!
                        </div>
                        @if (isset($packages))
                            <!--begin::Heading-->
                            <div class="mt-10 text-center">
                                <!--begin::Title-->
                                <h1 class="text-dark mb-3">Choose Bundle</h1>
                                <!--end::Title-->
                                <div class="row mb-5 ">
                                    <!--begin::Radio group-->
                                    <div data-kt-buttons="true">
                                        @php 
                                         $firstLoopActive = ''; // Default package id
                                        if($packageid != 0  || $packageid != 9 )
                                        {
                                            $firstLoopActive = 'active checked'; // Default package id
                                        }

                                        @endphp
                                        <!--begin::Radio button-->
                                        @foreach ($packages as $key => $package)
                                            <!--begin::Recommended Badge-->
                                            @if ($package->id == 4)
                                                {{-- You can change this condition as needed --}}
                                                <span
                                                    class="badge badge-light-success  top-0 end-0 mt-2 me-2 z-index-1  d-flex">
                                                    Most papulor
                                                </span>
                                            @endif
                                            <label
                                                @if ($package->id == 4) style="box-shadow: 10px 10px;" @endif
                                                data-id="{{ $package->id }}"
                                                class="btn btn-outline-success btn-outline btn-outline-dashed btn-active-light-success d-flex flex-stack text-start p-6 mb-5 {{ $firstLoopActive }}
                                                 ">


                                                <!--end::Recommended Badge-->

                                                <div class="d-flex align-items-center me-2">
                                                    <div
                                                        class="form-check form-check-custom form-check-solid form-check-success me-6">
                                                        <input class="form-control form-check-input " type="radio"
                                                            name="package_id"  {{ $firstLoopActive }}regi
                                                            {{ $package->id == 4 ? 'active checked' : '' }}
                                                            id="discount_percentage_{{ $key }}"
                                                            value="{{ $package->id }}"
                                                            data-price="{{ $package->price }}" data-discount="0"
                                                            data-name="{{ $package->package_title }}" />
                                                    </div>

                                                    <div class="flex-grow-1">
                                                        <h2 class="d-flex align-items-center fs-3 fw-bold flex-wrap">
                                                            {{ $package->package_title }}
                                                        </h2>
                                                    </div>
                                                </div>

                                                <div class="ms-5">
                                                    <span class="d-none old-price">
                                                        <span class="mb-2 text-danger">Rs</span>
                                                        <span class="fs-2x fw-bold text-danger"> <del>
                                                                {{ $package->price }} </del>
                                                        </span>
                                                    </span>

                                                    <span class="mb-2">Rs</span>
                                                    <span class="fs-2x fw-bold"
                                                        data-package-price="{{ $package->price }}"
                                                        data-package-id="{{ $package->id }}"
                                                        id="discounted_price_{{ $key }}">
                                                        {{ $package->price }}
                                                    </span>
                                                    <span class="fs-7 opacity-50">/
                                                        <span data-kt-element="period">Bundle</span>
                                                    </span>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-7 ">
                                    <table class="table table-bordered d-none" id="tbl" style="display: none">
                                        <thead>
                                            <tr>
                                                <th colspan="2" class="text-center">PURCHASE SUMMARY</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th>PRODUCT</th>
                                                <th>SUBTOTAL</th>
                                            </tr>
                                            <tr>
                                                <th><span id="tbl-prdouct-name">No Selected</span></th>
                                                <th><span id="tbl-price"></span></th>
                                            </tr>
                                            <tr>
                                                <th>DISCOUNT</th>
                                                <th><span id="tbl-discount"></span></th>
                                            </tr>
                                            <tr>
                                                <th>Tax</th>
                                                <th><span id="tbl-tax">Inclusive of all taxes</span></th>
                                            </tr>
                                            <tr>
                                                <th>TOTAL <span class="text-muted"> (Inclusive of all taxes)</span>
                                                </th>
                                                <th><span id="tbl-total"></span></th>
                                            </tr>

                                        </tbody>
                                    </table>

                                </div>

                                <x-input id="referral_code" class="form-control form-control-lg form-control-solid "
                                    type="hidden" name="referral_code" required placeholder="Enter Sponsor Code"
                                    value="{{ isset($referral_code) ? $referral_code : '' }}" />

                                <div class="col-6 mb-7 ">
                                    <label class="form-label fw-bolder text-dark fs-6">Discount Code</label>
                                    <x-input id="coupon_code" class="form-control form-control-lg form-control-solid"
                                        type="text" name="coupon_code" placeholder="Enter Discount Code" />
                                    <div id="coupon_details"></div>

                                </div>
                                <div class="col-6 mb-7">
                                    <input type="button" class="btn btn-lg btn-success w-100  mt-8"
                                        id="apply_coupon_btn" value="Apply Discount">
                                </div>


                            </div>
                        @endif
                        <!--end::Heading-->
                        <div class="modal-body text-danger">
                            <span class="fs-3 fw-bold text-danger">Note</span>
                            <ul>
                                <li>Nichy diye huy numbers k ilawa kisi or number py payment na karein.</li> </br>
                                <li>Numbers change hoty rehty hein jab ap payment krny lagy to website se number lazmi
                                    check kariye ga.</li> </br>
                                <li>Fees pay karny k bad screenshot us bandy ko bhejiye jis ny apko skillsider ki
                                    details di hein or payment done ka text msg kariye.</li>
                            </ul>
                        </div>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Logo</th>
                                    <th>Bank</th>
                                    <th>Account Name</th>
                                    <th>Account Number</th>
                                    <th>Action</th> <!-- Added Action Column -->
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payment_methods as $payment_method)
                                    <tr>
                                        <td>
                                            <img src="{{ asset('payment-method-image/' . $payment_method->logo) }}"
                                                width="50" alt="">
                                        </td>
                                        <td>{{ $payment_method->bank }}</td>
                                        <td>{{ $payment_method->account_name }}</td>
                                        <td id="account_number_{{ $payment_method->id }}">
                                            {{ $payment_method->account_number }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-success"
                                                onclick="copyAccountNumber('{{ $payment_method->id }}')">
                                                Copy
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Include Toastr CSS and JS -->
                        <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
                            rel="stylesheet" />
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

                        <script>
                            // Toastr Options
                            toastr.options = {
                                "closeButton": false,
                                "debug": false,
                                "newestOnTop": false,
                                "progressBar": false,
                                "positionClass": "toast-top-right",
                                "preventDuplicates": false,
                                "onclick": null,
                                "showDuration": "300",
                                "hideDuration": "1000",
                                "timeOut": "5000",
                                "extendedTimeOut": "1000",
                                "showEasing": "swing",
                                "hideEasing": "linear",
                                "showMethod": "fadeIn",
                                "hideMethod": "fadeOut"
                            };

                            // Copy Account Number Function
                            function copyAccountNumber(id) {
                                const copyText = document.getElementById('account_number_' + id).innerText;
                                navigator.clipboard.writeText(copyText).then(function() {
                                    toastr.success('Account number copied successfully!');
                                }, function(err) {
                                    toastr.error('Failed to copy account number!');
                                });
                            }
                        </script>



                        <!--end::Form-->
                    </div>
                    <!--end::Wrapper-->


                </div>
                <!--end::Content-->
                <!--begin::Footer-->
                <div class="d-flex flex-center flex-wrap fs-6 p-5 pb-0">
                    <!--begin::Links-->
                    <div class="d-flex flex-center fw-bold fs-6">
                        © 2025 SkillSider. All Rights Reserved
                    </div>
                    <!--end::Links-->
                </div>
                <!--end::Footer-->
            </div>
            <!--end::Body-->
        </div>
        <!--end::Authentication - Sign-up-->

        <!--Referral Code Modal start-->


    </div>
    <!--Referral Code Modal end-->


    </div>
    <!--end::Root-->
    <!--end::Main-->
    <!--begin::Javascript-->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        var hostUrl = "assets/";
    </script>
    <!--begin::Global Javascript Bundle(used by all pages)-->
    <script src="assets/plugins/global/plugins.bundle.js"></script>
    <script src="assets/js/scripts.bundle.js"></script>
    <!--end::Global Javascript Bundle-->
    <!--begin::Page Custom Javascript(used by this page)-->
    <script src="assets/js/custom/authentication/sign-up/general.js"></script>
    <!--end::Page Custom Javascript-->
    <!--end::Javascript-->
    <script>
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000); // <-- time in milliseconds
        /////form validation///
        function scrollToTop() {
            var currentPosition = window.scrollY;
            if (currentPosition > 0) {
                window.scrollTo(0, currentPosition - 20); // Scroll up by 20 pixels
                window.requestAnimationFrame(scrollToTop); // Call the function recursively
            }
        }
    </script>


    <script>
        $(document).ready(function() {
            $('.btn-outline-success').click(function() {
                // Remove shadow from all first (optional, if you want only one selected at a time)
                $('.btn-outline-success').css('box-shadow', 'none');

                // Add shadow to the clicked one
                $(this).css('box-shadow', '10px 10px');
            });
        });
    </script>
    @php
        $referral_code = Auth::user()->referral_code ?? '';
    @endphp

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const couponCodeInput = document.getElementById('coupon_code');
            const couponDetailsContainer = document.getElementById('coupon_details');
            const applyCouponBtn = document.getElementById('apply_coupon_btn');

            // Attach change listeners to all package radio buttons
            document.querySelectorAll('input[name="package_id"]').forEach(function(radio) {
                radio.addEventListener("change", function() {
                    updateTable(this);
                });
            });

            // Trigger the change for the initially selected package
            const checkedRadio = document.querySelector('input[name="package_id"]:checked');
            if (checkedRadio) {
                updateTable(checkedRadio);
            }

            // Apply Coupon Click
            applyCouponBtn.addEventListener('click', function() {
                let referralCode = document.getElementById('referral_code')?.value || '';

                axios.post('{{ route('coupons.check') }}', {
                    coupon_code: couponCodeInput.value,
                    referral_code: referralCode
                }).then(function(response) {
                    if (response.data.exists) {
                        const coupon = response.data.coupon;
                        const packageDiscounts = JSON.parse(coupon.pck_id);

                        // Update each package input & display
                        for (const packageId in packageDiscounts) {
                            if (packageDiscounts.hasOwnProperty(packageId)) {
                                const discountedPrice = parseFloat(packageDiscounts[packageId]);

                                const inputElement = document.querySelector(
                                    `input[name="package_id"][value="${packageId}"]`);
                                const priceElement = document.querySelector(
                                    `[data-package-id="${packageId}"]`);

                                if (inputElement) {
                                    inputElement.setAttribute("data-discount", discountedPrice);
                                }

                                if (priceElement) {
                                    priceElement.textContent = discountedPrice.toFixed(0);
                                    priceElement.setAttribute("data-discount", discountedPrice);

                                    // Show original price if hidden
                                    const parent = priceElement.closest('.ms-5');
                                    parent?.querySelector('.old-price')?.classList.remove('d-none');
                                }
                            }
                        }

                        couponDetailsContainer.innerHTML =
                            `<span class="text-success">Discount Applied</span>`;

                        // Update table for current selection
                        const activeRadio = document.querySelector(
                            'input[name="package_id"]:checked');
                        if (activeRadio) {
                            updateTable(activeRadio);
                        }

                    } else {
                        couponDetailsContainer.innerHTML =
                            `<span class="text-danger">Discount Code Not Found</span>`;
                        document.getElementById("tbl").style.display = "none";
                    }
                }).catch(function(error) {
                    console.error('Error:', error);
                });
            });

            // Function to update table based on selected package
            function updateTable(radio) {
                const name = radio.dataset.name;
                const price = parseFloat(radio.dataset.price) || 0;
                const discount = parseFloat(radio.dataset.discount) || 0;
                const discountedPrice = discount || price;

                document.getElementById("tbl").classList.remove("d-none");
                document.getElementById("tbl").style.display = "table";
                document.getElementById("tbl-prdouct-name").textContent = `${name} x 1`;
                document.getElementById("tbl-price").textContent = price;
                document.getElementById("tbl-discount").textContent = discount ? (price - discount) : 0;
                document.getElementById("tbl-total").textContent = discountedPrice;
            }
        });
    </script>



</body>
<!--end::Body-->

</html>
