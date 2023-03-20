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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContractController extends Controller
{
    /**
     * @OA\Get(
     *     path="/v1/contracts",
     *     operationId="contractAll",
     *     tags={"Contracts"},
     *     summary="Display a listing of contracts",
     *     @OA\Response(
     *         response=200,
     *         description="Show a listing of all contracts"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="The requested contract list wasn't found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     *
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
     * @OA\Post(
     *     path="/contracts",
     *     operationId="contractStore",
     *     tags={"Contracts"},
     *     summary="Store a newly created contract",
     *     security={
     *       {"api_key": {}},
     *     },
     *     @OA\Response(
     *         response="200",
     *         description="Everything is fine",
     *     ),
     * )
     *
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
     * @OA\Get(
     *     path="/v1/contracts/{contract}",
     *     operationId="contractShow",
     *     tags={"Contracts"},
     *     summary="Display a contract",
     *     @OA\Parameter(
     *         description="Contract ID required to retrieve the data.",
     *         in="path",
     *         name="contract",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="3", summary="Insert contract ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Show info of requested contract"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="The requested contract wasn't found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     *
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
     * @OA\Put(
     *     path="/v1/contracts/{contract}",
     *     operationId="contractUpdate",
     *     tags={"Contracts"},
     *     summary="Update a contract",
     *     @OA\Parameter(
     *         description="Contract ID required to update the contract.",
     *         in="path",
     *         name="contract",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="3", summary="Insert contract ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Updates info of requested contract"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="The requested contract wasn't found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     *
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
                foreach ($request['property']['ics_links'] as $ics_link) {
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
    /**
     * @OA\Put(
     *     path="/v1/contracts/publish/{contract}/{publish}",
     *     operationId="contractPublish",
     *     tags={"Contracts"},
     *     summary="Publish or Unpublish a contract",
     *     security={
     *       {"api_key": {}},
     *     },
     *     @OA\Response(
     *         response="200",
     *         description="Everything is fine",
     *
     *     ),
     * )
     *
     * Update the specified resource in storage.
     *
     * @param Contract $contract
     * @return ContractResource
     */
    public function publishUnpublish(Contract $contract, string $publish)
    {
        $contract->published = $publish;
        $contract->save();

        // Update price published in Joomla
        $query = "
            UPDATE ohdi9_avz_properties_precios_info_anexo
            SET published = " . $publish . "
            WHERE idpropiedad= " . $contract->property_id . " AND year = " . $contract->year;
        DB::statement($query);

        return new ContractResource($contract->load('property'));
    }

    /**
     * @OA\Delete(
     *     path="/v1/contracts/{contract}",
     *     operationId="contractDelete",
     *     tags={"Contracts"},
     *     summary="Deletes a contract",
     *     @OA\Parameter(
     *         description="Contract ID required to delte the contract.",
     *         in="path",
     *         name="contract",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="1", summary="Insert contract ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Deletes info of requested contract"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="The requested contract wasn't found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     *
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
     * @OA\Get(
     *     path="/v1/contracts/pdf/{contract}/{type}",
     *     operationId="pdfShow",
     *     tags={"Contracts"},
     *     summary="List a PDF",
     *     security={
     *       {"api_key": {}},
     *     },
     *     @OA\Response(
     *         response="200",
     *         description="Everything is fine",
     *     ),
     * )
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
     * @OA\Get(
     *     path="/v1/contracts/send/{contract}/{type}",
     *     operationId="pdfSend",
     *     tags={"Contracts"},
     *     summary="Send a contract PDF",
     *     @OA\Parameter(
     *         description="Contract ID required to send the pdf.",
     *         in="path",
     *         name="contract",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="3", summary="Insert contract ID number.")
     *     ),
     *     @OA\Parameter(
     *         description="Pdf type required to send the pdf.",
     *         in="path",
     *         name="type",
     *         required=true,
     *         @OA\Schema(type="string",enum={"initial", "draft", "renovation", "resend", "modification"}),
     *         @OA\Examples(example="string", value="enum", summary="Insert PDF type.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Sends the requested contract pdf"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="The email couldn't be sent."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * Send contract PDF.
     *
     * @param Contract $contract
     * @param string $type
     * @return JsonResponse
     * @throws \ReflectionException
     */
    public function send(Contract $contract, string $type)  // type = [ initial, draft, renovation, resend, modification ]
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
        $contractHist->contract_id = $contract->id;
        $contractHist->year = $contract->year;
        $contractHist->save();

        $pdf_result = (new GcPDF)->pdfFromContent($contractHist->content, $type, true);
        $pdf_file = $pdf_result->original['data']['file'];

        $contract->contract_file_path = $pdf_file;
        $contract->save();

        $contractSent = new ContractSent($contract, $type);  // get subject and body from template
        $contractSent->to($to);
        $contractSent->attach($pdf_file);

        if ($type == Contract::TYPE_INITIAL) {
            $contract->state = Contract::STATE_PENDING;
            $contract->status = Contract::STATUS_SENT;
            $contract->save();
        }
        if ($type == Contract::TYPE_RENOVATION || $type == Contract::TYPE_MODIFICATION) {
            $contract->state = Contract::STATE_SIGNED;
            $contract->status = Contract::STATUS_FINAL;
            $contract->save();
        }

        $message = __('The email has not been generated correctly');
        $contractSent->attach($pdf_file);

        if ($type == Contract::TYPE_MODIFICATION) {
            return response()->json([
                'data' => [
                    'message' => 'modification',
                    'email' => $contractSent,
                    'htmlBody' => $contractSent->getHtml(),
                    'file_url' => $pdf_result->original['data']['file_url'],
                    'file_name' => $pdf_result->original['data']['file_name']
                ]
            ], 200);
        }

        if (Mail::send($contractSent)) {
            $message = __('The email has been successfully generated');
        }

        return response()->json([
            'data' => [
                'message' => $message
            ]
        ], 200);
    }

    /**
     * @OA\Post(
     *     path="/v1/contracts/email/{contract}/{type}",
     *     operationId="pdfSendEmail",
     *     tags={"Contracts"},
     *     summary="Send a contract PDF by email",
     *     @OA\Parameter(
     *         description="Contract ID required to send the pdf via email.",
     *         in="path",
     *         name="contract",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="3", summary="Insert contract ID number.")
     *     ),
     *     @OA\Parameter(
     *         description="Pdf type required to send the pdf via email.",
     *         in="path",
     *         name="type",
     *         required=true,
     *         @OA\Schema(type="string",enum={"initial", "draft", "renovation", "resend", "modification"}),
     *         @OA\Examples(example="string", value="enum", summary="Insert PDF type.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Sends the requested contract pdf"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="The email couldn't be sent."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * Send contract PDF.
     *
     * @param Request $request
     * @param Contract $contract
     * @param string $type
     * @return JsonResponse
     * @throws \ReflectionException
     */
    public function email(Request $request, Contract $contract, string $type)  // type = [ initial, draft, renovation, resend, modification ]
    {
        //abort_if(Gate::denies('contract_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        // check required info
        $email = $request['email'];
        $to = $email['to'] ?? false;
        if (!$to) {
            throw new ApplicationException(
                __('No email to send'),
                400
            );
        }

        $contractSent = new ContractSent($contract, $type);  // get subject and body from template
        foreach ($email['to'] as $to) {
            $contractSent->to($to['address']);
        }
        //$contractSent->from($email['from']);
        $contractSent->subject($email['subject']);
        foreach ($email['attachments'] as $attachment) {
            $pdf_file = $attachment['file'];
            $contractSent->attach($pdf_file);
        }
        $contractSent->html($request['htmlBody']);

        $message = __('The email has not been generated correctly');

        if (Mail::send($contractSent)) {
            $message = __('The email has been successfully generated');
        }

        return response()->json([
            'data' => [
                'message' => $message
            ]
        ], 200);
    }
}
