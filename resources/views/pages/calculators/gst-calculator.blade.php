
@extends('layouts.app')

@section('title', 'GST Calculator - Calculate GST Online India')
@section('description', 'Free GST calculator for India. Calculate GST inclusive and exclusive amounts, CGST, SGST and IGST using different GST rates.')

@section('content')

<div class="gst-page container">

    <div class="gst-breadcrumb">
        <a href="{{ url('/') }}">Home</a> ›
        <a href="{{ url('/categories/calculators') }}">Calculators</a> ›
        GST Calculator
    </div>

    <div class="gst-heading">
        <span>🇮🇳 INDIAN TAX CALCULATOR</span>
        <h1>GST Calculator</h1>
        <p>
            Calculate GST, CGST, SGST and IGST instantly.
            Choose your GST rate and calculation type.
        </p>
    </div>

    <div class="gst-layout">

        {{-- INPUT PANEL --}}
        <div class="gst-input-card">

            <h2>Enter Amount Details</h2>

            <div class="gst-form-group">
                <label for="gstAmount">Amount (₹)</label>

                <div class="gst-amount-input">
                    <span>₹</span>
                    <input
                        type="number"
                        id="gstAmount"
                        value="10000"
                        min="0"
                        step="0.01"
                        placeholder="Enter amount"
                    >
                </div>
            </div>

            <div class="gst-form-group">
                <label>GST Calculation Type</label>

                <div class="gst-mode-options">
                    <label class="gst-mode-option">
                        <input type="radio" name="gstMode"
                               value="exclusive" checked>
                        <span>
                            <strong>Add GST</strong>
                            <small>Amount + GST</small>
                        </span>
                    </label>

                    <label class="gst-mode-option">
                        <input type="radio" name="gstMode"
                               value="inclusive">
                        <span>
                            <strong>Remove GST</strong>
                            <small>GST included in amount</small>
                        </span>
                    </label>
                </div>
            </div>

            <div class="gst-form-group">
                <label for="gstRate">GST Rate</label>

                <select id="gstRate">
                    <option value="5">5%</option>
                    <option value="12">12%</option>
                    <option value="18" selected>18%</option>
                    <option value="28">28%</option>
                </select>
            </div>

            <div class="gst-form-group">
                <label>Transaction Type</label>

                <div class="gst-mode-options">
                    <label class="gst-mode-option">
                        <input type="radio" name="gstTransaction"
                               value="intrastate" checked>
                        <span>
                            <strong>Intra-state</strong>
                            <small>CGST + SGST</small>
                        </span>
                    </label>

                    <label class="gst-mode-option">
                        <input type="radio" name="gstTransaction"
                               value="interstate">
                        <span>
                            <strong>Inter-state</strong>
                            <small>IGST</small>
                        </span>
                    </label>
                </div>
            </div>

            <div class="gst-form-actions">
                <button type="button" id="calculateGST">
                    Calculate GST
                </button>

                <button type="button" id="resetGST">
                    Reset
                </button>
            </div>

        </div>

        {{-- RESULT PANEL --}}
        <div class="gst-result-card" id="gstResultCard">

            <div class="gst-result-heading">
                <div>
                    <span>FINAL AMOUNT</span>
                    <h2 id="gstFinalAmount">₹11,800.00</h2>
                </div>

                <span class="gst-result-icon">₹</span>
            </div>

            <div class="gst-result-list">

                <div class="gst-result-row">
                    <span>Original Amount / Taxable Value</span>
                    <strong id="gstTaxableValue">₹10,000.00</strong>
                </div>

                <div class="gst-result-row">
                    <span>GST Amount</span>
                    <strong id="gstTotalTax">₹1,800.00</strong>
                </div>

                <div class="gst-result-row" id="cgstRow">
                    <span>CGST (9%)</span>
                    <strong id="gstCGST">₹900.00</strong>
                </div>

                <div class="gst-result-row" id="sgstRow">
                    <span>SGST (9%)</span>
                    <strong id="gstSGST">₹900.00</strong>
                </div>

                <div class="gst-result-row" id="igstRow" hidden>
                    <span>IGST (18%)</span>
                    <strong id="gstIGST">₹1,800.00</strong>
                </div>

                <div class="gst-result-row gst-total-row">
                    <span>Amount Payable</span>
                    <strong id="gstPayable">₹11,800.00</strong>
                </div>

            </div>

            <div class="gst-result-actions">
                <button type="button" id="copyGSTResult">
                    Copy Result
                </button>

                <button type="button" id="printGSTResult">
                    Print Result
                </button>
            </div>

            <p class="gst-copy-status" id="gstCopyStatus" aria-live="polite"></p>

        </div>

    </div>

    {{-- GST RATE CARDS --}}
    <section class="gst-rate-section">
        <h2>Common GST Rates in India</h2>

        <div class="gst-rate-grid">
            <div class="gst-rate-card">
                <strong>5%</strong>
                <span>GST Rate</span>
            </div>

            <div class="gst-rate-card">
                <strong>12%</strong>
                <span>GST Rate</span>
            </div>

            <div class="gst-rate-card">
                <strong>18%</strong>
                <span>GST Rate</span>
            </div>

            <div class="gst-rate-card">
                <strong>28%</strong>
                <span>GST Rate</span>
            </div>
        </div>

        <p class="gst-note">
            These are common calculator rate options, not a determination
            of the applicable GST rate for a particular product or service.
            Actual GST treatment depends on the applicable classification
            and current tax rules.
        </p>
    </section>

    {{-- INFORMATION --}}
    <section class="gst-information">

        <h2>What is a GST Calculator?</h2>

        <p>
            A GST calculator helps you calculate the Goods and Services Tax
            on a transaction. You can add GST to a taxable amount or extract
            the GST component from an amount that already includes tax.
        </p>

        <h3>GST Calculation Formula</h3>

        <div class="gst-formula">
            <p><strong>GST Amount</strong> = Taxable Amount × GST Rate ÷ 100</p>
            <p><strong>Amount with GST</strong> = Taxable Amount + GST Amount</p>
            <p><strong>Taxable Value (inclusive)</strong> = Inclusive Amount ÷ (1 + GST Rate ÷ 100)</p>
        </div>

        <h3>Frequently Asked Questions</h3>

        <details>
            <summary>What is GST?</summary>
            <p>GST stands for Goods and Services Tax. It is an indirect tax applicable to the supply of goods and services in India.</p>
        </details>

        <details>
            <summary>What is the difference between CGST and SGST?</summary>
            <p>For an applicable intra-state supply, GST is generally split into Central GST (CGST) and State GST (SGST).</p>
        </details>

        <details>
            <summary>When is IGST applicable?</summary>
            <p>IGST generally applies to inter-state supplies and certain other supplies covered by GST law.</p>
        </details>

        <details>
            <summary>Can I calculate GST-inclusive prices?</summary>
            <p>Yes. Select Remove GST to find the taxable value and GST component from an amount that already includes GST.</p>
        </details>

    </section>

</div>

@endsection

@section('scripts')
<script src="{{ asset('js/gst-calculator.js') }}"></script>
@endsection
