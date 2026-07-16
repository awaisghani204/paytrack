<?php

namespace App\Mail;

use App\Models\Employee;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmployeeInviteMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Employee $employee,
        public string $signedUrl
    ) {}

    public function build()
    {
        return $this->subject("You've been invited to PayTrack")
            ->view('emails.employee-invite');
    }
}
