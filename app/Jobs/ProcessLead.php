<?php
namespace App\Jobs;
use App\Mail\NewDemoRequest;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
class ProcessLead implements ShouldQueue {
 use Queueable;
 public function __construct(public Lead $lead) {}
 public function handle(): void {
  $l=$this->lead;
  $admins=User::where('is_admin',true)->pluck('email');
  if ($admins->isEmpty()) $admins=collect([config('bikrify.admin_email')]);
  // One queued email per admin: addresses stay private and a failure retries only that one.
  foreach ($admins as $email) Mail::to($email)->queue(new NewDemoRequest($l));
  if ($l->email) Mail::raw("Hi {$l->name},\n\nThanks for contacting Bikrify. We received your request and will reach out within one business day to set up your free demo.\n\nBikrify team",
   fn($m)=>$m->to($l->email)->subject('We got your demo request'));
 }
}
