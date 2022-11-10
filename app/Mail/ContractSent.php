<?php

namespace App\Mail;

use App\Models\Contract;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContractSent extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * The contract instance.
     *
     * @var \App\Models\Contract
     */
    protected Contract $contract;

    /**
     * Create a new message instance.
     *
     * @param  \App\Models\Contract  $contract
     * @return void
     */
    public function __construct(Contract $contract)
    {
        $this->contract = $contract;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.contract.sent', [
                'contractId' => $this->contract->id,
                'title' => 'titulo',
                'body' => 'cuerpo'
            ]);
    }

    public function attach($file, array $options = [])
    {
        return parent::attach($file, $options);
    }
}
