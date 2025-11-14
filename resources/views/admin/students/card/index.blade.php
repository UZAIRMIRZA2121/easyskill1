@extends('layouts.admin.master')

@section('admin')
    <style>
        /* General Card Styling */
        .package-body.card {
            padding: 1rem;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }

        .package-body.card .package {
            position: relative;
            display: block;
            width: 100%;
        }

        .packages_body_inner {
            padding: 1rem;
        }

        /* Theme Selection Section */
        .flex.gap-4 {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .flex.gap-4 img {
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .flex.gap-4 img:hover {
            transform: scale(1.05);
            border-color: #3b82f6;
        }

        /* Main Card Section */
        .relative.w-full.max-w-sm {
            position: relative;
            width: 100%;
            height: 25rem;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin: 0 auto;
        }

        .relative.w-full.max-w-sm img {
            object-fit: cover;
        }

        .absolute.inset-0 {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        /* Text on top of Image */
        .absolute.inset-0 .text-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            z-index: 10;
        }

        .text-2xl.font-bold {
            font-size: 3rem;
            /* Adjusted font size */
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .text-lg.font-semibold {
            font-size: 1.5rem;
            /* Adjusted font size */
            font-weight: semi-bold;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        /* Styling for Image Hover in the Theme Selection */
        img.cursor-pointer:hover {
            cursor: pointer;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .relative.w-full.max-w-sm {
                height: 22rem;
                /* Reduced height for medium screens */
            }

            .text-2xl.font-bold {
                font-size: 2.5rem;
                /* Reduced font size on medium screens */
            }

            .text-lg.font-semibold {
                font-size: 1.3rem;
                /* Adjusted font size on medium screens */
            }
        }

        @media (max-width: 1024px) {
            .relative.w-full.max-w-sm {
                height: 18rem;
                /* Reduced height for smaller screens */
            }

            .text-2xl.font-bold {
                font-size: 2rem;
                /* Reduced font size on smaller screens */
            }

            .text-lg.font-semibold {
                font-size: 1.2rem;
                /* Adjusted font size on smaller screens */
            }

            .flex.gap-4 {
                flex-wrap: wrap;
                justify-content: center;
            }

            .flex.gap-4 img {
                width: 80px;
                /* Adjusted image size on smaller screens */
                height: 50px;
                /* Adjusted image size */
            }
        }

        @media (max-width: 768px) {
            .relative.w-full.max-w-sm {
                max-width: 100%;
                height: 15rem;
                /* Adjusted height for mobile screens */
            }

            .text-2xl.font-bold {
                font-size: 1.75rem;
                /* Adjusted font size on mobile screens */
            }

            .text-lg.font-semibold {
                font-size: 1.1rem;
                /* Adjusted font size on mobile screens */
            }

            .flex.gap-4 {
                flex-wrap: wrap;
                justify-content: center;
            }

            .flex.gap-4 img {
                width: 70px;
                /* Adjusted image size for mobile */
                height: 40px;
                /* Adjusted image size for mobile */
            }
        }
    </style>
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1 d-none">
                        <li class="breadcrumb-item text-muted">
                            <a href="#" class="text-muted text-hover-primary">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Card </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="container package_container">
            <!-- Theme Selection Section -->
            <div class="card mb-2">
                <div class="card-header cursor-pointer w-100 text-center">
                    <h1 class="d-block m-auto">
                        <span>
                            <img src="{{ asset('sidebaricon/giftbox.png') }}" alt="" width="30px"
                                class="mx-3 mb-3">Cards
                        </span>
                    </h1>
                </div>
            </div>

            <div class="package-body card">
                <div id="gold-package" class="package" style="display: block;">
                    <div class="packages_body_inner">
                        <h2 class="text-lg font-semibold mb-4">Select sub-theme</h2>
                        <div class="flex gap-4 mb-6">
                            @foreach ($themes as $theme)
                                <img src="{{ asset($theme) }}"
                                    class="w-32 h-20 object-cover rounded cursor-pointer border-2 border-transparent hover:border-blue-500 transition"
                                    width="100" onclick="changeBackground('{{ asset($theme) }}')" />
                            @endforeach
                        </div>

                        <!-- Buttons for Date Ranges -->
                        <div class="flex gap-4 mb-6" style="float: right; margin-top: 20px;">
                            <button class="btn btn-primary" onclick="fetchEarnings('today')">Today</button>
                            <button class="btn btn-primary" onclick="fetchEarnings('7days')">Last 7 Days</button>
                            <button class="btn btn-primary" onclick="fetchEarnings('30days')">Last 30 Days</button>
                            <!-- Download Button -->
                            <button class="btn btn-warning downloadBtn d-none ">
                                Download
                            </button>
                        </div>


                    </div>
                </div>
            </div>


            <!-- Main Card Section -->
            <div class="package-body card">
                <div id="gold-package" class="package" style="display: block;">
                    <div class="packages_body_inner">
                        <div class="relative w-full max-w-sm h-64 rounded-xl overflow-hidden shadow-lg mx-auto card-to-download"
                            id="">
                            <img id="mainImage" src="{{ asset($defaultImage) }}" alt="Card Background"
                                class="absolute top-0 left-0 w-full h-full object-cover z-0" />
                            <div class="absolute inset-0 flex items-center justify-center z-10">
                                <div class="text-center text-white">
                                    <h2 class="text-2xl font-bold drop-shadow-md mb-2">
                                        {{ Auth::user()->first_name }}-{{ Auth::user()->last_name }}
                                    </h2>
                                    <div id="earnings-display" class="text-lg font-semibold drop-shadow-md">
                                        <!-- Earnings will be displayed here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        // Click event for the download button
        $('.downloadBtn').on('click', function() {
            $(this).text('Downloading...').prop('disabled',
                true); // Optional: disable the button to prevent multiple clicks


            // Capture the content of the card using html2canvas
            html2canvas($('.card-to-download')[0]).then(function(canvas) {
                // Convert the canvas to a data URL (PNG format)
                var dataUrl = canvas.toDataURL('image/png');

                // Create a temporary link element to download the image
                var link = document.createElement('a');
                link.href = dataUrl; // Set the link's href to the data URL
                link.download = 'card-image.png'; // Set the filename for the download

                // Trigger the click event on the link to start the download
                link.click();
            });
        });
    });
</script>

<script>
    function changeBackground(imageUrl) {
        document.getElementById('mainImage').src = imageUrl;
    }

    function fetchEarnings(period) {
        // Show loading text while the data is being fetched
        document.getElementById('earnings-display').innerHTML = 'Loading...';

        // Get the URL of the 'get-earnings' route
        var url = "{{ route('get-earnings') }}";

        // Make an AJAX call to fetch earnings data
        $.ajax({
            url: url, // Use the route URL
            method: 'GET',
            data: {
                period: period
            },
            success: function(response) {
                document.querySelector('.downloadBtn').classList.remove(
                    'd-none'); // Remove the 'd-none' class to make the button visible
                document.querySelector('.downloadBtn').disabled = false; // Enable the button
                document.querySelector('.downloadBtn').innerHTML =
                    'Download'; // Set the button text to 'Download'

                // Update the earnings amount
                document.getElementById('earnings-display').innerHTML = 'Earnings: ' + response.earnings;

            },
            error: function() {
                // Handle error
                document.getElementById('earnings-display').innerHTML = 'Error fetching earnings.';
            }
        });
    }
</script>
