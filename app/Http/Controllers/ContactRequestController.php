<?php

namespace App\Http\Controllers;

use App\Models\ContactRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactRequestController extends Controller
{
    private const NAME_RULE = "regex:/^(?=.*\\p{L})[\\p{L}\\p{N} .'-]+$/u";
    private const EMAIL_RULE = 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/';
    private const PHONE_RULE = 'regex:/^[0-9]{10,12}$/';
    private const SUCCESS_MESSAGE = 'Thank you! Your request was submitted successfully. We will be in touch soon.';

    public function storeContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', self::NAME_RULE],
            'email' => ['required', 'string', 'email', 'max:254', self::EMAIL_RULE],
            'phone' => ['required', 'string', self::PHONE_RULE],
            'subject' => ['required', 'string', 'max:200'],
            'company' => ['required', 'string', 'max:200'],
            'industry' => ['required', 'in:Hospitality,Retail,Educational Institution,Office,Recreational Facility,Warehouse,Other'],
            'interest' => ['required', 'in:Energy Monitoring,Energy Optimization,Consulting & Advisory,Data Insights & Analytics'],
            'msg' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        ContactRequest::create([
            'form_type' => 'contact',
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'company' => $data['company'],
            'subject' => $data['subject'],
            'industry' => $data['industry'],
            'interest' => $data['interest'],
            'message' => $data['msg'],
        ]);

        return redirect()->route('contact')->with('success', self::SUCCESS_MESSAGE);
    }

    public function storeDemo(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', self::NAME_RULE],
            'company' => ['required', 'string', 'max:200'],
            'email' => ['required', 'string', 'email', 'max:254', self::EMAIL_RULE],
            'phone' => ['required', 'string', self::PHONE_RULE],
            'role' => ['required', 'in:owner,facility_manager,building_manager,property_manager,energy_manager,sustainability_manager,other'],
            'building_portfolio' => ['nullable', 'string', 'max:255'],
            'number_of_sites' => ['nullable', 'in:1,2-5,6-20,21-50,50+'],
            'region' => ['nullable', 'string', 'max:255'],
            'interest' => ['required', 'in:energy_monitoring,energy_optimization,energy_assessment,pilot_poc,other'],
            'message' => ['nullable', 'string', 'max:5000'],
            'terms' => ['accepted'],
        ]);

        ContactRequest::create([
            'form_type' => 'demo',
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'company' => $data['company'],
            'role' => $data['role'],
            'building_portfolio' => $data['building_portfolio'] ?? null,
            'number_of_sites' => $data['number_of_sites'] ?? null,
            'region' => $data['region'] ?? null,
            'interest' => $data['interest'],
            'message' => $data['message'] ?? null,
        ]);

        return redirect()->route('request.demo')->with('success', self::SUCCESS_MESSAGE);
    }
}
