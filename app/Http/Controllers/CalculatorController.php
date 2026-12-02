<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CalculatorController extends Controller
{
    /**
     * Age Calculator
     */
    public function age(): View
    {
        return view('pages.calculators.age-calculator');
    }

    /**
     * Percentage Calculator
     */
    public function percentage(): View
    {
        return view('pages.calculators.percentage-calculator');
    }

    /**
     * EMI Calculator
     */
    public function emi(): View
    {
        return view('pages.calculators.emi-calculator');
    }

    /**
     * GST Calculator
     */
    public function gst(): View
    {
        return view('pages.calculators.gst-calculator');
    }

    /**
     * Salary Calculator
     */
    public function salary(): View
    {
        return view('pages.calculators.salary-calculator');
    }

    /**
     * Discount Calculator
     */
    public function discount(): View
    {
        return view('pages.calculators.discount-calculator');
    }

    /**
     * Interest Calculator
     */
    public function interest(): View
    {
        return view('pages.calculators.interest-calculator');
    }

    public function incomeTax(): View
    {
        return view('pages.calculators.income-tax-calculator');
    }

    public function sip(): View
    {
        return view('pages.calculators.sip-calculator');
    }

    public function bmi(): View
    {
        return view('pages.calculators.bmi-calculator');
    }

    public function loanEligibility(): View
    {
        return view('pages.calculators.loan-eligibility-calculator');
    }

}
