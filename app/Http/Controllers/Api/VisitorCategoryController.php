<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VisitorCategoryMaster;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class VisitorCategoryController extends Controller
{
    public function index()
    {
        $data = VisitorCategoryMaster::where('isDelete', 0)
            ->where('iStatus', 1)
            ->orderBy('id', 'DESC')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'strVisitorCategory' => $item->strVisitorCategory,
                    'strIP' => $item->strIP,
                    'iStatus' => $item->iStatus,
                    'isDelete' => $item->isDelete,
                    // 'entry_by' => $item->entry_by,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at
                ];
            });

        return response()->json([
            'status' => true,
            'data'   => $data
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'strVisitorCategory' => 'required|string|max:255|unique:visitor_category_masters,strVisitorCategory'
            ],
            [
                'strVisitorCategory.required' => 'Visitor category is required.',
                'strVisitorCategory.unique'   => 'This visitor category already exists.',
                // 'strVisitorCategory.max'      => 'Visitor category must not exceed 255 characters.',
                // 'strVisitorCategory.string'   => 'Visitor category must be a valid text.'
            ]
        );
    
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        $category = VisitorCategoryMaster::create([
            'strVisitorCategory' => $request->strVisitorCategory,
            'strIP'              => $request->ip(),
            'entry_by'           => $request->entry_by ?? 0,
            'iStatus'            => 1,
            'isDelete'           => 0
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Visitor category added successfully',
            'data'    => $category
        ]);
    }

    public function show(Request $request) // Changed from show(Request $request)
    {   
        
        $data = VisitorCategoryMaster::where('id', $request->id) // Changed from $request->id
                ->where('isDelete', 0)
                ->first();

        if (!$data) {
            return response()->json([
                'status' => false,
                'message' => 'Record not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $data
        ], 200);
    }

    public function update(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|exists:visitor_category_masters,id',
                'strVisitorCategory' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('visitor_category_masters', 'strVisitorCategory')
                        ->ignore($request->id)
                ]
            ],
            [
                'id.required' => 'Visitor category ID is required.',
                'id.exists'   => 'Visitor category not found.',
        
                'strVisitorCategory.required' => 'Visitor category is required.',
                'strVisitorCategory.unique'   => 'This visitor category already exists.',
                // 'strVisitorCategory.max'      => 'Visitor category must not exceed 255 characters.',
                // 'strVisitorCategory.string'   => 'Visitor category must be a valid text.'
            ]
        );
        
        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors()
            ], 422);
        }
    
        $category = VisitorCategoryMaster::find($request->id);
    
        if (!$category) {
            return response()->json([
                'status'  => false,
                'message' => 'Visitor category not found.'
            ], 404);
        }
    
        $category->update([
            'strVisitorCategory' => $request->strVisitorCategory,
            'strIP'              => $request->ip()
        ]);
    
        return response()->json([
            'status'  => true,
            'message' => 'Visitor category updated successfully'
        ]);
    }

    public function destroy(Request $request)
    {
        $category = VisitorCategoryMaster::find($request->id);
        if (!$category) {
            return response()->json([
                'status'  => false,
                'message' => 'Visitor category not found.'
            ], 404);
        }
        $category->update([
            'isDelete' => 1
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Visitor category deleted successfully'
        ]);
    }
}
