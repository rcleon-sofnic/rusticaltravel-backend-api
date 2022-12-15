<?php

namespace App\Mail;

use App\Classes\GcContractHelper;
use App\Classes\GcPDF;
use App\Exceptions\ApplicationException;
use App\Models\Contract;
use App\Models\Template;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;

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
    public function __construct(Contract $contract, $type)
    {
        GcContractHelper::setLanguage($contract);
        $this->contract = $contract;
        $params = $this->getParams($contract, $type);
        $this->subject = $this->getSubject(Template::Email_templates[$type], $params);
        $this->html = $this->getBody(Template::Email_templates[$type], $params);
        $this->from = $this->getFrom($type);
        $this->getAttachment($type);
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
                'body' => $this->html
            ]);
    }

    public function attach($file, array $options = [])
    {
        return parent::attach($file, $options);
    }

    /**
     * Get template
     *
     * @param int $id
     * @return string
     */
    private function getSubject($id, $params = null) {
        $template = Template::find($id);
        $html = $template->asunto; //EN
        if (App::isLocale('es')) {
            $html = $template->asunto_lnges; //ES
        }

        if (isset($params)) {
            foreach ($params as $key => $value) {
                $html = str_replace($key, $value, $html);
            }
        }
        return $html;
    }

    /**
     * Get template
     *
     * @param int $id
     * @return string
     */
    private function getBody($id, $params = null) {
        $template = Template::find($id);
        $html = $template->cuerpo; //EN
        if (App::isLocale('es')) {
            $html = $template->cuerpo_lnges; //ES
        }

        if (isset($params)) {
            foreach ($params as $key => $value) {
                if (is_array($value)) {
                    $value = implode("<br>", $value);
                }
                $html = str_replace($key, $value, $html);
            }
        }
        return $html;
    }

    private function getFrom($type) {
        return match ($type) {
            Contract::TYPE_DRAFT, Contract::TYPE_INITIAL => 'newadditions@rusticaltravel.com',
            Contract::TYPE_RENOVATION, Contract::TYPE_MODIFICATION => 'homeowners@rusticaltravel.com',
        };
    }

    private function getAttachment($type) {
        if ($type==Contract::TYPE_INITIAL) {
            $file = $this->getGeneralConditionsFile();
            $this->attach($file);
        }
    }

    private function getGeneralConditionsFile() {
        $content = file_get_contents(env('URL_PDF_GENERAL_CONDITIONS_'. strtoupper(App::getLocale())));
        $propertyName = GcPDF::getFilterPropertyName($this->contract->property->name);
        $file = __('General_Collaboration_Agreements').'-'.$propertyName.'.pdf';
        if (is_writable(env('PATH_PDF'). '/')) {
            file_put_contents(env('PATH_PDF'). '/' . $file, $content);
        }
        return env('PATH_PDF'). '/' . $file;
    }

    private function getParams($contract, $type) {
        $contract = Contract::loadWithRelations($contract);
        $params['[[NOMBRE_DEL_PROPIETARIO]]'] = $contract['property']['owners'][0]['given_name'];
        $params['[[NUMERO_DE_ENVIO]]'] = GcPDF::getNumVersion($contract, $type);
        $params['[[PROPERTY_NAME]]'] = $contract['property']['name'];
        $params['[[CONTRACT_YEAR]]'] = $contract['year'];

        if ($type == Contract::TYPE_INITIAL) {
            $params['[[LINK_DE_CONFIRMACION]]'] = GcContractHelper::generarLinkSeguroDePago(
                $contract['id'],
                Contract::CONTRACT_SCRIPT_JOOMLA_PATH,
                true,
                'contracts'
            );
        }
        return $params;
    }

    public function getHtml() {
        return $this->html;
    }
}
