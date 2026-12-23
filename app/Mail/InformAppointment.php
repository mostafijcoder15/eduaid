<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class InformAppointment extends Mailable{

    use Queueable, SerializesModels;

    public $appointment;

    public function __construct(\App\Model\Appointment $appointment){

        $this->appointment=$appointment;

    }

    public function build(){

        return $this->view('emails.inform_appointment')->subject('New Appointment');

    }

}
