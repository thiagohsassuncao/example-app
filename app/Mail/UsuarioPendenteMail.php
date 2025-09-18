<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Usuario;

class UsuarioPendenteMail extends Mailable
{
    
    use Queueable, SerializesModels;

    
    public $usuario;

    public function __construct(Usuario $usuario)
    {
        $this->usuario = $usuario;
    }
    /*
    public function build()
    {
        return $this->subject('Novo Cadastro ou Alteração Pendente de Aprovação')
            ->markdown('emails.usuario_pendente');
    }
    */

    public function build()
    {
    return $this->subject('Aprovação de Usuário')
                ->view('emails.simples');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Usuario Pendente Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.usuario_pendente',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
    
}
