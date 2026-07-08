<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class UpdateStatusPengajuan extends Notification
{
    use Queueable;

    public $pesan;
    public $url;
    public $catatan;
    public $status;

    public function __construct($pesan, $url, $catatan = null, $status = null)
    {
        $this->pesan   = $pesan;
        $this->url     = $url;
        $this->catatan = $catatan;
        $this->status  = $status;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'pesan'   => $this->pesan,
            'url'     => $this->url,
            'catatan' => $this->catatan,
            'status'  => $this->status,
        ];
    }
}