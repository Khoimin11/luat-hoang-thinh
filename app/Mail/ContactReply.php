<?php

namespace App\Mail;

use App\Models\Consultation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactReply extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Consultation $consultation) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Luật Hoàng Thịnh đã tiếp nhận yêu cầu tư vấn',
        );
    }

    public function content(): Content
    {
        $name = e($this->consultation->name);
        $service = e($this->consultation->service);

        return new Content(
            htmlString: <<<HTML
                <p>Xin chào {$name},</p>
                <p>Chúng tôi đã nhận được yêu cầu tư vấn của bạn về dịch vụ: {$service}.</p>
                <p>Đội ngũ Luật Hoàng Thịnh sẽ liên hệ lại với bạn trong thời gian sớm nhất.</p>
                <p>Trân trọng,<br>Cty Luật Hoàng Thịnh</p>
                HTML,
        );
    }
}
