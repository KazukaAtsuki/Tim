<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class GetStartedAdminController extends Controller
{
    /**
     * Display the get started form
     */
    public function index()
    {
        return view('admin.getstarted');
    }

    /**
     * Handle form submission
     */
    public function submit(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'nullable|string|max:255',
            'project_details' => 'required|string|min:20',
        ], [
            'name.required' => 'Nama lengkap wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'project_details.required' => 'Detail proyek wajib diisi',
            'project_details.min' => 'Detail proyek minimal 20 karakter',
        ]);

        try {
            // Save to database
            DB::table('project_inquiries')->insert([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'company' => $validated['company'] ?? null,
                'project_details' => $validated['project_details'],
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Send email notification (optional)
            $this->sendNotificationEmail($validated);

            // Redirect with success message
            return redirect()->back()->with('success', 'Terima kasih! Permintaan Anda telah berhasil dikirim. Tim kami akan segera menghubungi Anda.');

        } catch (\Exception $e) {
            // Log error
            \Log::error('Get Started Form Error: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan. Silakan coba lagi nanti.']);
        }
    }

    /**
     * Send notification email
     */
    private function sendNotificationEmail($data)
    {
        try {
            // Configure your email settings in .env file
            Mail::send('emails.project-inquiry', ['data' => $data], function ($message) use ($data) {
                $message->to(config('mail.admin_email', 'admin@genzys.com'))
                    ->subject('New Project Inquiry from ' . $data['name']);

                $message->replyTo($data['email'], $data['name']);
            });
        } catch (\Exception $e) {
            \Log::error('Email sending failed: ' . $e->getMessage());
        }
    }
}