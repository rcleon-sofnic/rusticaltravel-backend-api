<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Models\RelationshipsTrait;
use Illuminate\Support\Facades\DB;
use Config;
use Auth;


abstract class AbstractController extends \App\Http\Controllers\Controller
{
    /**
     * @var
     */
    protected $model;

    protected $model_path;
    protected $store_class;
    protected $resource;

    /**
     * @var \App\Helper\Logger
     */
    protected $logger;
    protected $logType;

    protected $filterable;
    protected $select;
    protected $joins;
    protected $search;


    /**
     * ControllerAbstract constructor.
     */
    public function __construct()
    {
        if (isset($this->model_class) && ! empty($this->model_class)) {
            $model_path = 'App\Models\\'.$this->model_class;
            $this->model = new $model_path;
        }

        $this->logger = new \App\Helper\Logger;
        $this->logType = 'system';
    }

    public function parentPermisos($accion='', $items='') {
        return true;
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function index(Request $request)
    {
        if (!$this->parentPermisos('index')) {
            $msg = "Acceso no permitido";
            return response()->json(['error' => $msg], 403);
        }
        return $this->model->get($this->resource, $request);
    }

    /**
     * @param $id
     * @param Request $request
     * @return mixed
     */
    public function show($id, Request $request)
    {
        if (!$this->parentPermisos('index')) {
            /* $msg = "Acceso no permitido";
            return response()->json(['error' => $msg], 403); */
            return array();
        }
        return $this->model->get($this->resource, $request, $id);
    }

    /**
     * @param $request
     * @return mixed
     */
    public function parentStore($request)
    {
        if (!$this->parentPermisos('store')) {
            $msg = "Acción no permitida";
            return response()->json(['error' => $msg], 403);
        }
        if (!is_array($request)) {
            $request = $request->all();
        }
        return $this->model->create($request);
    }

    /**
     * @param $request
     * @param $id
     * @return mixed
     */
    public function parentUpdate($request, $id)
    {
        if (!$this->parentPermisos('update')) {
            $msg = "Acción no permitida";
            return response()->json(['error' => $msg], 403);
        }
        $item = $this->model->findOrFail($id);
        if (!is_array($request)) {
            $request = $request->all();
        }
        $item->update($request);
        return $item;
    }

    /**
     * @param $id
     * @return int
     */
    public function destroy($id)
    {
        try {
            if (!$this->parentPermisos('delete')) {
                $msg = "Acción no permitida";
                return response()->json(['error' => $msg], 403);
            }
            $item = $this->model->findOrFail($id);
            $item->destroy();
            return 204;
        } catch (\Throwable $e) {
            $msg = $e;
            if ($e->errorInfo[0]=="23000") {
                $er = str_replace('`', '', $e->errorInfo[2]);
                $ini = strpos($er,'.') + 1;
                $lng = strpos($er,',') - strpos($er,'.') - 1;
                $trel = substr($er, $ini, $lng);
                //echo $er .'-'. $ini .'-'. $lng. '-' .$trel;
                $msg = "No se puede eliminar el elemento por que está relacionado con uno o varios ".$trel;
            }
            return response()->json(['error' => $msg], 403);
        }
    }
}
