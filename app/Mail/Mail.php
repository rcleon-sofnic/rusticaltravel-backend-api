<?php
/*
 *
 * @category RusticalTravel
 * @package RusticalTravel/__MODULE__
 * @author Mj SANTOS <mariajose.santos@ebolution.com>
 * @copyright 2022 Rustical Travel
 * @license https://www.rusticaltravel.com/ Proprietary
 */

namespace App\Mail;

use App\Models\Mailing;
use Illuminate\Contracts\Mail\Mailable as MailableContract;
use Illuminate\Mail\Mailable;

class Mail
{
    /**
     * Send a new mailable message instance.
     *
     * @param \Illuminate\Mail\Mailable $mailable
     * @return bool
     * @throws \ReflectionException
     */
    public static function send(Mailable $mailable)
    {
        $mailing = new Mailing();
        $mailing->from_email = env('FROM_CONTRACTS');
        $mailing->to = $mailable->to[0]['address'];
        $mailing->subject = 'Send Contract';
        $mailing->body = $mailable->render();
        $mailing->attachments = json_encode([$mailable->attachments[0]['file']]);
        $mailing->createdAt = date('Y-m-d H:i:s');
        $mailing->status = 'pending';
        $mailing->save();
        return true;
    }

}

