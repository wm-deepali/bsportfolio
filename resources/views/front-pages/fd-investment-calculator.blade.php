@extends('layouts.app')

@push('styles')
    <style>
        .fd-section {
            padding: 70px 0;
            background: #f5f8ff;
        }

        .fd-card {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.08);
        }

        .fd-left {
            padding: 50px;
            border-right: 1px solid #edf0f7;
        }

        .fd-right {
            padding: 50px 40px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .fd-title {
            font-size: 48px;
            font-weight: 800;
            color: #1d2b4f;
            margin-bottom: 15px;
        }

        .fd-desc {
            color: #6b7280;
            font-size: 18px;
            margin-bottom: 50px;
        }

        .fd-input-box {
            margin-bottom: 45px;
        }

        .fd-input-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .fd-input-header label {
            font-size: 20px;
            font-weight: 700;
            color: #1d2b4f;
        }

        .fd-input-value {
            font-size: 30px;
            font-weight: 800;
            color: #3b5bdb;
        }

        .fd-slider {
            width: 100%;
            appearance: none;
            height: 10px;
            border-radius: 30px;
            background: #dfe7ff;
            outline: none;
        }

        .fd-slider::-webkit-slider-thumb {
            appearance: none;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #3b5bdb;
            border: 4px solid #fff;
            box-shadow: 0 4px 14px rgba(59, 91, 219, 0.35);
            cursor: pointer;
        }

        .fd-result-title {
            font-size: 24px;
            color: #4b5563;
        }

        .fd-result-amount {
            font-size: 50px;
            font-weight: 900;
            color: #1d2b4f;
            line-height: 1;
            margin: 18px 0 25px;
        }

        .fd-chart-wrap {
            width: 280px;
            height: 280px;
            margin: 0 auto 25px;
        }

        .fd-result-box {
            background: #f8faff;
            padding: 25px;
            border-radius: 18px;
        }

        .fd-result-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 18px;
            font-size: 20px;
        }

        .fd-result-item:last-child {
            margin-bottom: 0;
        }

        .fd-result-item span {
            color: #6b7280;
        }

        .fd-result-item strong {
            color: #111827;
        }

        .fd-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 280px;
            height: 58px;
            margin-top: 30px;
            background: linear-gradient(135deg, #3b5bdb, #2948c7);
            color: #fff;
            border-radius: 14px;
            font-size: 18px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .fd-btn:hover {
            color: #fff;
            text-decoration: none;
            transform: translateY(-2px);
        }

        .fd-growth-box {
            margin-top: 45px;
            background: #fff;
            border-radius: 24px;
            padding: 45px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
        }

        .fd-growth-box h3 {
            font-size: 34px;
            font-weight: 800;
            color: #1d2b4f;
            margin-bottom: 15px;
        }

        .fd-growth-box p {
            color: #6b7280;
            font-size: 17px;
            line-height: 1.8;
        }

        @media(max-width:991px) {

            .fd-left {
                border-right: none;
                border-bottom: 1px solid #edf0f7;
                padding: 35px;
            }

            .fd-right {
                padding: 35px 20px;
            }

            .fd-title {
                font-size: 36px;
            }

            .fd-result-amount {
                font-size: 48px;
            }

            .fd-chart-wrap {
                width: 240px;
                height: 240px;
            }

            .fd-btn {
                width: 100%;
                min-width: auto;
            }

        }
    </style>

@endpush

@section('content')

    <!-- Start Breadcrumb 
        ============================================= -->
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light"
        style="background-image: url({{ asset('assets/img/banner/23.jpg') }});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Fixed Deposit Investment Calculator</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                        <li class="active">FD Investment Calculator</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- FD CALCULATOR SECTION -->



    <div class="fd-section">

        <div class="container">

            <div class="text-center mb-5">

                <h2 class="fd-title">LUMSUM CALCULATOR</h2>

                <p class="fd-desc">
                    Estimate your Fixed Deposit maturity amount and understand how long-term investment grows your wealth
                    securely.
                </p>

            </div>

            <div class="fd-card">

                <div class="row no-gutters">

                    <!-- LEFT -->
                    <div class="col-lg-5 fd-left">

                        <!-- INVESTMENT -->
                        <div class="fd-input-box">

                            <div class="fd-input-header">
                                <label>Investment Amount</label>
                                <div class="fd-input-value" id="fdAmountValue"></div>
                            </div>

                            <input type="range" min="10000" max="10000000" value="500000" step="10000" class="fd-slider"
                                id="fdAmount">

                        </div>

                        <!-- YEARS -->
                        <div class="fd-input-box">

                            <div class="fd-input-header">
                                <label>Investment Duration</label>
                                <div class="fd-input-value" id="fdYearsValue"></div>
                            </div>

                            <input type="range" min="1" max="40" value="10" class="fd-slider" id="fdYears">

                        </div>

                        <!-- RATE -->
                        <div class="fd-input-box">

                            <div class="fd-input-header">
                                <label>Interest Rate</label>
                                <div class="fd-input-value" id="fdRateValue"></div>
                            </div>

                            <input type="range" min="3" max="30" value="7.5" step="0.1" class="fd-slider" id="fdRate">

                        </div>

                    </div>

                    <!-- RIGHT -->
                    <div class="col-lg-7 fd-right">

                        <div class="fd-result-title">
                            Estimated Maturity Value After <strong id="fdYearText"></strong>
                        </div>

                        <div class="fd-result-amount" id="fdMaturityValue"></div>

                        <div class="fd-chart-wrap">
                            <canvas id="fdChart"></canvas>
                        </div>

                        <div class="fd-result-box">

                            <div class="fd-result-item">
                                <span>Principal Amount</span>
                                <strong id="fdPrincipal"></strong>
                            </div>

                            <div class="fd-result-item">
                                <span>Total Interest Earned</span>
                                <strong id="fdInterest"></strong>
                            </div>

                        </div>

                        <a href="contact.html" class="fd-btn">
                            Start Safe Investment Planning
                        </a>

                    </div>

                </div>

            </div>

            <!-- LONG TERM BENEFITS -->

            <div class="fd-growth-box">

                <h3>Why Long-Term Fixed Deposits Matter?</h3>

                <p>
                    Long-term Fixed Deposits help investors create stable and predictable wealth growth with lower risk
                    exposure. The power of compounding allows interest earned to generate additional returns over time,
                    making FDs an excellent choice for conservative investors, retirement planning, and financial stability
                    goals.
                </p>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>

        const fdAmount = document.getElementById('fdAmount');
        const fdYears = document.getElementById('fdYears');
        const fdRate = document.getElementById('fdRate');

        const fdAmountValue = document.getElementById('fdAmountValue');
        const fdYearsValue = document.getElementById('fdYearsValue');
        const fdRateValue = document.getElementById('fdRateValue');

        const fdMaturityValue = document.getElementById('fdMaturityValue');
        const fdPrincipal = document.getElementById('fdPrincipal');
        const fdInterest = document.getElementById('fdInterest');
        const fdYearText = document.getElementById('fdYearText');

        function formatCurrency(amount) {

            return amount.toLocaleString('en-IN', {
                maximumFractionDigits: 0
            });

        }

        const ctx = document.getElementById('fdChart').getContext('2d');

        let fdChart = new Chart(ctx, {

            type: 'doughnut',

            data: {
                labels: ['Principal Amount', 'Interest Earned'],
                datasets: [{
                    data: [500000, 530000],
                    backgroundColor: ['#3b5bdb', '#16a34a'],
                    borderWidth: 0,
                    hoverOffset: 8
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }

        });

        function updateSlider(slider) {

            let percentage =
                ((slider.value - slider.min) / (slider.max - slider.min)) * 100;

            slider.style.background =
                `linear-gradient(to right,#3b5bdb ${percentage}%,#dfe7ff ${percentage}%)`;

        }

        function calculateFD() {

            let P = parseFloat(fdAmount.value);
            let years = parseFloat(fdYears.value);
            let rate = parseFloat(fdRate.value);

            let maturity = P * Math.pow((1 + rate / 100), years);

            let interest = maturity - P;

            fdAmountValue.innerHTML =
                '\u20B9 ' + formatCurrency(P);

            fdYearsValue.innerHTML =
                years + ' Yrs';

            fdRateValue.innerHTML =
                rate + '%';

            fdMaturityValue.innerHTML =
                '\u20B9 ' + formatCurrency(maturity);

            fdPrincipal.innerHTML =
                '\u20B9 ' + formatCurrency(P);

            fdInterest.innerHTML =
                '\u20B9 ' + formatCurrency(interest);

            fdYearText.innerHTML =
                years + ' Years';

            fdChart.data.datasets[0].data = [P, interest];

            fdChart.update();

            updateSlider(fdAmount);
            updateSlider(fdYears);
            updateSlider(fdRate);

        }

        fdAmount.addEventListener('input', calculateFD);
        fdYears.addEventListener('input', calculateFD);
        fdRate.addEventListener('input', calculateFD);

        calculateFD();

    </script>
@endpush