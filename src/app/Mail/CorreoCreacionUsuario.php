<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CorreoCreacionUsuario extends Mailable
{
    use Queueable, SerializesModels;


    public $email;
    public $password;

    public function __construct($email, $password)
    {
        $this->email = $email;
        $this->password = $password;
    }

    public function build()
    {
        return $this->subject('Tus credenciales de acceso')
                    ->view('emails.usuario-creado')
                    ->with([
                        'email' => $this->email,
                        'password' => $this->password,
                    ]);
    }
}
