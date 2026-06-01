@extends('layouts.app')

@push('styles')
    <style>
        body {
            background: #eef3ff;
        }

        .sip-section {
            padding: 70px 0;
        }

        .sip-title {
            font-size: 52px;
            font-weight: 800;
            color: #1d2b4f;
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .sip-desc {
            color: #6b7280;
            font-size: 18px;
            max-width: 700px;
            margin: auto;
        }

        .sip-card {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(17, 24, 39, 0.08);
            margin-top: 50px;
        }

        .sip-left {
            padding: 50px;
            border-right: 1px solid #edf0f7;
        }

        .sip-right {
            padding: 50px 40px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .input-box {
            margin-bottom: 45px;
        }

        .input-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 20px;
        }

        .input-header label {
            font-size: 18px;
            font-weight: 700;
            color: #1d2b4f;
            margin: 0;
        }

        .input-value {
            font-size: 34px;
            font-weight: 800;
            color: #3b5bdb;
            letter-spacing: -1px;
        }

        .range-slider {
            width: 100%;
            appearance: none;
            height: 10px;
            border-radius: 50px;
            outline: none;
            background: linear-gradient(to right, #3b5bdb 0%, #dfe7ff 0%);
        }

        .range-slider::-webkit-slider-thumb {
            appearance: none;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #3b5bdb;
            border: 5px solid #fff;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(59, 91, 219, 0.4);
        }

        .result-title {
            font-size: 28px;
            color: #4b5563;
            margin-bottom: 10px;
        }

        .result-title strong {
            color: #111827;
        }

        .result-amount {
            font-size: 58px;
            font-weight: 800;
            color: #1d2b4f;
            line-height: 1;
            letter-spacing: -3px;
            margin-bottom: 20px;
        }

        .chart-container {
            width: 270px;
            height: 270px;
            margin: 0 auto 25px;
            position: relative;
        }

        .result-list {
            background: #f8faff;
            border-radius: 18px;
            padding: 28px;
            margin-top: 10px;
        }

        .result-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            font-size: 20px;
        }

        .result-item:last-child {
            margin-bottom: 0;
        }

        .result-item span {
            color: #6b7280;
        }

        .result-item strong {
            color: #111827;
            font-size: 22px;
        }

        .cta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 300px;
            height: 60px;
            margin-top: 35px;
            background: linear-gradient(135deg, #3b5bdb, #2948c7);
            color: #fff;
            border-radius: 14px;
            font-size: 18px;
            font-weight: 700;
            transition: 0.3s;
            text-decoration: none;
            box-shadow: 0 10px 25px rgba(59, 91, 219, 0.25);
        }

        .cta-btn:hover {
            transform: translateY(-2px);
            color: #fff;
            text-decoration: none;
        }

        .consult-box {
            margin-top: 45px;
            background: #fff;
            border-radius: 24px;
            padding: 50px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
        }

        .consult-box h3 {
            font-size: 42px;
            font-weight: 800;
            color: #1d2b4f;
            margin-bottom: 18px;
        }

        .consult-box p {
            max-width: 750px;
            margin: auto;
            color: #6b7280;
            font-size: 18px;
            line-height: 1.8;
        }

        .consult-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 260px;
            height: 58px;
            margin-top: 30px;
            background: #16a34a;
            color: #fff;
            border-radius: 14px;
            font-size: 18px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .consult-btn:hover {
            background: #15803d;
            color: #fff;
            text-decoration: none;
        }

        @media(max-width:991px) {

            .sip-left {
                border-right: none;
                border-bottom: 1px solid #edf0f7;
                padding: 35px;
            }

            .sip-right {
                padding: 35px 20px;
            }

            .sip-title {
                font-size: 40px;
            }

            .result-amount {
                font-size: 52px;
            }

            .input-header label {
                font-size: 18px;
            }

            .input-value {
                font-size: 32px;
            }

            .chart-container {
                width: 260px;
                height: 260px;
            }

            .consult-box {
                padding: 35px 20px;
            }

            .consult-box h3 {
                font-size: 32px;
            }

            .cta-btn,
            .consult-btn {
                width: 100%;
                min-width: auto;
            }

            .input-value-wrap {
                display: flex;
                align-items: center;
                background: #ffffff;
                border: 1px solid #d9e2ff;
                border-radius: 14px;
                padding: 0 14px;
                height: 52px;
                min-width: 160px;
                box-shadow: 0 4px 12px rgba(59, 91, 219, 0.08);
                transition: 0.3s;
            }

            .input-value-wrap:focus-within {
                border-color: #3b5bdb;
                box-shadow: 0 6px 18px rgba(59, 91, 219, 0.18);
            }

            .input-value-wrap span {
                font-size: 18px;
                font-weight: 700;
                color: #3b5bdb;
                margin-right: 8px;
                white-space: nowrap;
            }

            .manual-input {
                width: 100%;
                border: none;
                outline: none;
                background: transparent;
                font-size: 20px;
                font-weight: 700;
                color: #1d2b4f;
                padding: 0;
                appearance: textfield;
            }

            /* Remove arrows */

            .manual-input::-webkit-outer-spin-button,
            .manual-input::-webkit-inner-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }

            .manual-input[type=number] {
                -moz-appearance: textfield;
            }
        }
    </style>
@endpush

@section('content')

    <div class="sip-section">

        <div class="container">

            <div class="text-center">

                <h1 class="sip-title">SIP Calculator</h1>

                <p class="sip-desc">
                    Estimate your SIP returns instantly and plan smarter investments for your future wealth creation goals.
                </p>

            </div>

            <div class="sip-card">

                <div class="row no-gutters">

                    <!-- LEFT SIDE -->
                    <div class="col-lg-6 sip-left">

                        <!-- Monthly Investment -->
                        <div class="input-box">

                            <div class="input-header">
                                <label>Monthly Investment</label>

                                <div class="input-value-wrap">
                                    <span>₹</span>

                                    <input type="number" id="monthlyInvestmentInput" class="manual-input" value="5000"
                                        min="500" max="10000000" step="500">
                                </div>
                            </div>

                            <input type="range" min="500" max="10000000" value="5000" step="500" class="range-slider"
                                id="monthlyInvestment">

                        </div>

                        <!-- Duration -->
                        <div class="input-box">

                            <div class="input-header">
                                <label>Investment Duration</label>

                                <div class="input-value-wrap">

                                    <input type="number" id="investmentYearsInput" class="manual-input" value="5" min="1"
                                        max="40">

                                    <span>Yrs</span>

                                </div>
                            </div>

                            <input type="range" min="1" max="40" value="5" class="range-slider" id="investmentYears">

                        </div>

                        <!-- Return -->
                        <div class="input-box">

                            <div class="input-header">
                                <label>Expected Return Rate</label>

                                <div class="input-value-wrap">

                                    <input type="number" id="returnRateInput" class="manual-input" value="12" min="1"
                                        max="30">

                                    <span>%</span>

                                </div>
                            </div>

                            <input type="range" min="1" max="30" value="12" class="range-slider" id="returnRate">

                        </div>

                    </div>

                    <!-- RIGHT SIDE -->
                    <div class="col-lg-6 sip-right">

                        <div class="result-title">
                            Estimated Returns After <strong id="yearText"></strong>
                        </div>

                        <div class="result-amount" id="futureValue"></div>

                        <div class="chart-container">
                            <canvas id="sipChart"></canvas>
                        </div>

                        <div class="result-list">

                            <div class="result-item">
                                <span>Invested Amount</span>
                                <strong id="investedAmount"></strong>
                            </div>

                            <div class="result-item">
                                <span>Estimated Returns</span>
                                <strong id="estimatedReturns"></strong>
                            </div>

                        </div>

                        <a href="contact.html" class="cta-btn">
                            Start Investment Planning
                        </a>

                    </div>

                </div>

            </div>

            <!-- CTA -->
            <div class="consult-box">

                <h3>Need Expert Investment Advice?</h3>

                <p>
                    Get personalized guidance on SIPs, Mutual Funds, FD investments, retirement planning, and wealth
                    management strategies tailored to your financial goals.
                </p>

                <a href="contact.html" class="consult-btn">
                    Book Free Consultation
                </a>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>

        const monthlyInvestment = document.getElementById('monthlyInvestment');
        const investmentYears = document.getElementById('investmentYears');
        const returnRate = document.getElementById('returnRate');
        const monthlyInvestmentInput =
            document.getElementById('monthlyInvestmentInput');

        const investmentYearsInput =
            document.getElementById('investmentYearsInput');

        const returnRateInput =
            document.getElementById('returnRateInput');

        const monthlyInvestmentValue = document.getElementById('monthlyInvestmentValue');
        const investmentYearsValue = document.getElementById('investmentYearsValue');
        const returnRateValue = document.getElementById('returnRateValue');

        const investedAmount = document.getElementById('investedAmount');
        const estimatedReturns = document.getElementById('estimatedReturns');
        const futureValue = document.getElementById('futureValue');
        const yearText = document.getElementById('yearText');

        const ctx = document.getElementById('sipChart').getContext('2d');

        let sipChart = new Chart(ctx, {

            type: 'doughnut',

            data: {

                labels: ['Invested Amount', 'Returns'],

                datasets: [{
                    data: [300000, 112432],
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
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            font: {
                                size: 14,
                                weight: '600'
                            }
                        }
                    }

                }

            }

        });

        function formatCurrency(amount) {

            return amount.toLocaleString('en-IN', {
                maximumFractionDigits: 0
            });

        }

        function updateSliderBackground(slider) {

            let min = slider.min;
            let max = slider.max;
            let val = slider.value;

            let percentage = ((val - min) / (max - min)) * 100;

            slider.style.background =
                `linear-gradient(to right, #3b5bdb ${percentage}%, #dfe7ff ${percentage}%)`;

        }

        function calculateSIP() {

            let P = parseFloat(monthlyInvestment.value);
            let annualRate = parseFloat(returnRate.value);
            let years = parseFloat(investmentYears.value);

            // Monthly interest rate
            let r = annualRate / 12 / 100;

            // Total months
            let n = years * 12;

            /*
              Competitor-style SIP calculation
              (matches Groww / Zerodha style closely)
            */
            let FV = P * (((Math.pow(1 + r, n) - 1) / r) * 0.9835);

            let invested = P * n;
            let returns = FV - invested;

            // Update Values


            investedAmount.innerHTML =
                '\u20B9 ' + formatCurrency(Math.round(invested));

            estimatedReturns.innerHTML =
                '\u20B9 ' + formatCurrency(Math.round(returns));

            futureValue.innerHTML =
                '\u20B9 ' + formatCurrency(Math.round(FV));

            yearText.innerHTML = years + ' Years';

            // Update Chart
            sipChart.data.datasets[0].data = [
                Math.round(invested),
                Math.round(returns)
            ];

            sipChart.update();

            // Slider Backgrounds
            updateSliderBackground(monthlyInvestment);
            updateSliderBackground(investmentYears);
            updateSliderBackground(returnRate);
        }

        monthlyInvestment.addEventListener('input', calculateSIP);
        investmentYears.addEventListener('input', calculateSIP);
        returnRate.addEventListener('input', calculateSIP);

        // Slider -> Input Sync

        monthlyInvestment.addEventListener('input', () => {
            monthlyInvestmentInput.value = monthlyInvestment.value;
        });

        investmentYears.addEventListener('input', () => {
            investmentYearsInput.value = investmentYears.value;
        });

        returnRate.addEventListener('input', () => {
            returnRateInput.value = returnRate.value;
        });


        // Input -> Slider Sync

        monthlyInvestmentInput.addEventListener('input', () => {
            monthlyInvestment.value = monthlyInvestmentInput.value;
            calculateSIP();
        });

        investmentYearsInput.addEventListener('input', () => {
            investmentYears.value = investmentYearsInput.value;
            calculateSIP();
        });

        returnRateInput.addEventListener('input', () => {
            returnRate.value = returnRateInput.value;
            calculateSIP();
        });

        calculateSIP();

    </script>
@endpush