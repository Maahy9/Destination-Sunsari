<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\BaseController as BaseController;
use App\Models\Destination;
use App\Http\Resources\DestinationResource;
use Dotenv\Validator;
use Illuminate\Http\JsonResponse as JsonResponse;

class DestinationController extends BaseController
{
    //
    protected $fillable = [
        'name', 'description'
    ];

    public function index(): JsonResponse
    {
        $destinations = Destination::all();
        return $this->sendResponse(DestinationResource::collection($destinations), 'Destinations Retrieved successfully.');
    }

    public function store(Request $request): JsonResponse
    {
        $input = $request->all();

        $validator = Validator::make($input, [
            'name' => 'required',
            'description' => 'required'
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $destinations = Destination::create($input);

        return $this->sendResponse(new DestinationResource($destinations), 'Destination created successfully.');
    }

    public function show($id): JsonResponse
    {
        $destinations = Destination::find($id);

        if (is_null($destinations)) {
            return $this->sendError('Destination Not Found.');
        }

        return $this->sendResponse(new DestinationResource($destinations), 'Destination Retrieved Successfully.');
    }
    public function update(Request $request, Destination $destinations): JsonResponse
    {
        $input = $request->all();

        $validator = Validator::make($input, [
            'name' => 'required',
            'description' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors());
        }

        $destinations->name = $input['name'];
        $destinations->description = $input['description'];
        $destinations->save();

        return $this->sendResponse(new DestinationResource($destinations), 'Destination Updated Successfully.');
    }

    public function destroy(Destination $destinations): JsonResponse
    {
        $destinations->delete();

        return $this->sendResponse([], 'Destination deleted successfully');
    }
}
