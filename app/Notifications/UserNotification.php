<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class UserNotification extends Notification
{
    use Queueable;
    protected $lead_data,$action_type, $addedBy;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($lead_data,$action_type,$addedBy=NULL)
    {
        $this->lead_data      = $lead_data;
        $this->action_type    = $action_type;
        $this->addedBy        = $addedBy; 
         
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toDatabase($notifiable)
    {
        return [
            'lead_data'  => $this->lead_data,// data information
            'action_type' => $this->action_type, // creator
            'addedBy' => $this->addedBy, // creator 
            'user'    => $notifiable // send
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
