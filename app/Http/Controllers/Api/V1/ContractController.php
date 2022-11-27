<?php
/**
 * @category RusticalTravel
 * @package RusticalTravel/__MODULE__
 * @author Mj SANTOS <mariajose.santos@ebolution.com>
 * @copyright 2022 Rustical Travel
 * @license https://www.rusticaltravel.com/ Proprietary
 */

namespace App\Http\Controllers\Api\V1;

use App\Classes\GcPDF;
use App\Classes\GcContractHelper;
use App\Exceptions\ApplicationException;
use App\Http\Controllers\Controller;
use App\Http\Requests\ContractRequest;
use App\Http\Resources\ContractResource;
use App\Mail\ContractSent;
use App\Mail\Mail;
use App\Models\Contract;
use App\Models\ContractHistory;
use App\Models\Iban;
use App\Models\PropertiesIcsLink;
use App\Models\Property;
use Illuminate\Http\JsonResponse;

class ContractController extends Controller
{

    const CONTRACT_SCRIPT_JOOMLA_PATH = 'feedback/contract-confirmation';

    /**
     * Display a listing of the resource.
     *
     * @return ContractResource
     */
    public function index()
    {
        //abort_if(Gate::denies('contract_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ContractResource(Contract::with(['property'])->get());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ContractRequest $request
     * @return ContractResource
     */
    public function store(ContractRequest $request)
    {
        $contractData = $request->all();
        $contractData['state'] = Contract::STATE_NEW;
        $contractData['status'] = Contract::STATUS_PENDING;
        $contractData = Contract::retrieveDefaultInfo($contractData);
        $request->merge($contractData);

        $contract = Contract::create($request->all());

        return (new ContractResource($contract->load('property')));
    }

    /**
     * Display the specified resource.
     *
     * @param Contract $contract
     * @return ContractResource
     */
    public function show(Contract $contract)
    {
        //abort_if(Gate::denies('contract_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ContractResource($contract->load('property'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param ContractRequest $request
     * @param Contract $contract
     * @return ContractResource
     */
    public function update(ContractRequest $request, Contract $contract)
    {
        $contractData = $request->all();
        $contractData = Contract::prepareAndValidateEnteredData($contractData, $contract, $request);
        $request->merge($contractData);

        $contract->update($request->all());

        if ($request->has('property')) {
            $prop = Property::find($request['property']['id'])->load('icsLinks');
            $prop->update($request['property']);

            if (isset($request['property']['iban'])) {
                $iban = Iban::find($request['property']['iban']['id']);
                $iban->update($request['property']['iban']);
            }
            if (isset($request['property']['ics_links'])) {
                $ics_links_old = array_column($prop->icsLinks->toArray(), 'id', 'id');
                foreach ($request['property']['ics_links'] as $ics_link){
                    if (isset($ics_link['id'])) {
                        if ($ics = PropertiesIcsLink::find($ics_link['id'])) {
                            $ics->update($ics_link);
                            unset($ics_links_old[$ics_link['id']]);
                        }
                    } else {
                        $ics = new PropertiesIcsLink($ics_link);
                        $ics_link['id_propiedad'] = $request['property']['id'];
                        $ics->create($ics_link);
                    }
                }
                foreach ($ics_links_old as $key => $del_ics) {
                    $ics = PropertiesIcsLink::find($del_ics);
                    $ics->delete();
                }
            }
        }

        // After model save we check if state/status must change
        $contractData = Contract::loadByIdWithRelations($contract->id);
        $hasChanged = false;
        $contractData = Contract::updateStateStatus($contractData, $hasChanged);
        if ($hasChanged) {
            $request->merge($contractData);
            $contract->update($request->all());
        }

        return (new ContractResource($contract->load('property')));
    }

    public function publishUnpublish(Contract $contract, string $publish)
    {
        $contractData = Contract::loadWithRelations($contract);
        // actualizar ohdi9_avz_properties_precios_info_anexo related don el property_id y el year del contract


        // Si no da error no se actualiza
        return false;


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Contract $contract
     * @return JsonResponse
     */
    public function destroy(Contract $contract)
    {
        //abort_if(Gate::denies('contract_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $contract->delete();
        return response()->json(['message' => 'Deleted content'], 200);
    }

    /**
     * Create contract PDF.
     *
     * @param Contract $contract
     * @param string $type
     * @return JsonResponse
     */
    public function pdf(Contract $contract, string $type)
    {
        //abort_if(Gate::denies('contract_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return (new GcPDF)->pdf($contract, $type);
    }

    /**
     * Send contract PDF.
     *
     * @param Contract $contract
     * @param string $type
     * @return JsonResponse
     * @throws \ReflectionException
     */
    public function send(Contract $contract, string $type)  // type = [ initial, draft, renovation, resend ]
    {
        //abort_if(Gate::denies('contract_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        // check required info
        $to = $contract->property->owners[0]->email ?? false;
        $adminLoggedUser = '';
        if (!$to) {
            throw new ApplicationException(
                __('Contract owner email NOT informed'),
                400
            );
        }

        // init data
        $now = now();
        $contractHist = new ContractHistory();
        $contractHist->content = json_encode(Contract::loadWithRelations($contract));
        $contractHist->message =
            sprintf(
                __('Data communicated by email (to %s) on: %s at %sh (%s)'),
                $to,
                date("d-m-Y", strtotime($now)),
                date("H:i", strtotime($now)),
                $adminLoggedUser // TODO get real logged user
            );
        $contractHist->created_at = $now;
        $contractHist->type = $type;
        $contractHist->property_id = $contract->property->id;
        $contractHist->save();

        if ($type == Contract::TYPE_INITIAL) {
            $contract->state = Contract::STATE_PENDING;
            $contract->status = Contract::STATUS_SENT;

            $contract->save();
        }
        if ($type == Contract::TYPE_RENOVATION) {
            $contract->state = Contract::STATE_PENDING;
            $contract->status = Contract::STATUS_SENT;

            $contract->save();
        }

        $data = (new GcPDF)->pdfFromContent($contractHist->content, $type, true);
        $pdf_file = $data->original['data']['file'];
        $message = __('Email was not sent');

        // TODO para ser usado en un email de type INITIAL, link seguro de confirmacion
        $linkSeguroPago = GcContractHelper::generarLinkSeguroDePago(
            $contract['id'],
            self::CONTRACT_SCRIPT_JOOMLA_PATH
        );

        $contractSent = new ContractSent($contract);
        $contractSent->to($to);
        $contractSent->attach($pdf_file);
        // if (Mail::to($to)->send($contractSent)) {
        //    $message = __('Email was sent');
        // }
        if (Mail::send($contractSent)) {
            $message = __('Email was sent');
        }

        return response()->json([
            'data' => [
                'message' => $message
            ]
        ], 200);
    }

}
