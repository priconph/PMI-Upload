<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Models\SystemOneHrisEmployeeInfo;
use App\Models\SystemOneSubcon;
use Yajra\DataTables\DataTables;

class UserModelController extends Controller
{
    public function viewImage(Request $request) 
    {
        // if ($request->ajax()) {
            $employees = SystemOneHrisEmployeeInfo::select(
                'EmpNo', 
                'FirstName',
                'MiddleName', 
                'LastName'
            )->where('EmpStatus', '1');

            return DataTables::of($employees)
                ->addColumn('full_name', function ($row) {
                    // Concatenate names, handling blank/null middle names cleanly
                    return str_replace(['Ã±', 'Ã‘'], ['ñ', 'Ñ'], trim(implode(' ', array_filter([
                        $row->FirstName,
                        $row->MiddleName,
                        $row->LastName
                    ]))));
                })
                ->addColumn('image', function ($row) {
                    $baseUrl = 'http://systemone/otks_main/otks_attendance/pmi_pictures/';
                    $empNo = e($row->EmpNo);

                    // Timestamp para sa cache-busting
                    $version = time(); 
                    $jpgUrl = $baseUrl . $empNo . '.jpg?v=' . $version;
                    $pngUrl = $baseUrl . $empNo . '.png?v=' . $version;

                    return '
                    <div class="emp-image-wrapper" data-empno="' . $empNo . '">
                        <div class="image-hover-container position-relative d-inline-block overflow-hidden rounded cursor-pointer" 
                            data-bs-toggle="modal" 
                            data-bs-target="#imageModal" 
                            data-empno="' . $empNo . '">
                            <img src="' . $jpgUrl . '" 
                                data-fallback="' . $pngUrl . '"
                                alt="' . $empNo . '" 
                                height="100" 
                                width="150" 
                                class="img-blur-target d-block" 
                                style="object-fit: contain; transition: filter 0.3s ease, transform 0.3s ease;" 
                                onerror="handleImageError(this)" />
                            <div class="image-hover-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50 text-white fw-bold text-center fs-7" 
                                style="opacity: 0; transition: opacity 0.3s ease; font-size: 10px; line-height: 1.1; pointer-events: none;">
                                Update Image
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm d-none upload-btn" data-bs-toggle="modal" data-bs-target="#imageModal" data-empno="' . $empNo . '">
                            Upload Image
                        </button>
                    </div>';
                })
                ->rawColumns(['image'])
                ->make(true);
        // }
    }

    public function viewSignature(Request $request) 
    {
            $employees = SystemOneHrisEmployeeInfo::select(
                'EmpNo', 
                'FirstName', 
                'MiddleName', 
                'LastName'
            )->where('EmpStatus', '1');

            $subcons = SystemOneSubcon::select(
                'EmpNo', 
                'FirstName', 
                'MiddleName', 
                'LastName'
            )->where('EmpStatus', '1');

            $query = $employees->union($subcons);

            return DataTables::of($query)
                ->addColumn('full_name', function ($row) {
                    return str_replace(['Ã±', 'Ã‘'], ['ñ', 'Ñ'], trim(implode(' ', array_filter([
                        $row->FirstName,
                        $row->MiddleName,
                        $row->LastName
                    ]))));
                    
                })
                ->addColumn('ALL', function ($row) {
                    $empNo = e($row->EmpNo);
                    $version = time(); // Cache-busting timestamp

                    // Local RapidX path check
                    $rapidxBasePath = base_path('/../RapidX_E-Signature/' . $empNo);
                    $rapidxExists = is_file($rapidxBasePath . '.png') || is_file($rapidxBasePath . '.PNG');

                    // Primary PNG and uppercase PNG fallbacks
                    $systemoneUrl = 'http://systemone/hris/esignature/' . $empNo . '.png?v=' . $version;
                    $systemoneFallback = 'http://systemone/hris/esignature/' . $empNo . '.PNG?v=' . $version;

                    $rapidUrl = 'http://rapid/ACDCS/e_signatures/' . $empNo . '.png?v=' . $version;
                    $rapidFallback = 'http://rapid/ACDCS/e_signatures/' . $empNo . '.PNG?v=' . $version;

                    // Unique IDs gamit ang empNo
                    $sysOneBadgeId = 'badge-systemone-' . $empNo;
                    $rapidBadgeId  = 'badge-rapid-' . $empNo;

                    return '
                    <div class="esign-badge-group d-flex flex-column align-items-start" data-empno="' . $empNo . '">
                        <!-- System One Badge & Probe -->
                        <div class="my-1 d-inline-block position-relative">
                            <span id="' . $sysOneBadgeId . '" class="badge bg-secondary text-white p-2" style="font-size: 12px; min-width: 100px; display: inline-block; text-align: center;">System One</span>
                            <img src="' . $systemoneUrl . '" data-fallback="' . $systemoneFallback . '" class="d-none" onload="handleBadgeSuccess(this, \'' . $sysOneBadgeId . '\')" onerror="handleSignatureBadgeError(this, \'' . $sysOneBadgeId . '\')" />
                        </div>

                        <!-- Rapid Badge & Probe -->
                        <div class="my-1 d-inline-block position-relative">
                            <span id="' . $rapidBadgeId . '" class="badge bg-secondary text-white p-2" style="font-size: 12px; min-width: 100px; display: inline-block; text-align: center;">Rapid</span>
                            <img src="' . $rapidUrl . '" data-fallback="' . $rapidFallback . '" class="d-none" onload="handleBadgeSuccess(this, \'' . $rapidBadgeId . '\')" onerror="handleSignatureBadgeError(this, \'' . $rapidBadgeId . '\')" />
                        </div>

                        <!-- RapidX Badge (Local) -->
                        <div class="my-1 d-inline-block">
                            <span class="badge ' . ($rapidxExists ? 'bg-success' : 'bg-danger') . ' text-white p-2" style="font-size: 12px; min-width: 100px; display: inline-block; text-align: center;">RapidX</span>
                        </div>
                    </div>';
                })
                ->addColumn('upload', function ($row) {

                    $empNo = e($row->EmpNo);
                    $version = time(); // Cache-busting timestamp

                    // System 1 (Primary local/server URL)
                    $rapidxUrl = '/RapidX_E-Signature/' . $empNo . '.png?v=' . $version;

                    // Fallback System URLs to verify on client side
                    $systemoneUrl = 'http://systemone/hris/esignature/' . $empNo . '.png?v=' . $version;
                    $rapidUrl = 'http://rapid/ACDCS/e_signatures/' . $empNo . '.png?v=' . $version;

                    return '
                    <div class="emp-image-wrapper" data-empno="' . $empNo . '">
                        <div class="image-hover-container position-relative d-inline-block overflow-hidden rounded cursor-pointer" 
                            data-bs-toggle="modal" 
                            data-bs-target="#signatureModal" 
                            data-empno="' . $empNo . '">
                            <img src="' . $rapidxUrl . '" 
                                data-systemone="' . $systemoneUrl . '"
                                data-rapid="' . $rapidUrl . '"
                                alt="' . $empNo . '" 
                                height="100" 
                                width="150" 
                                class="img-blur-target d-block" 
                                style="object-fit: contain; transition: filter 0.3s ease, transform 0.3s ease;" 
                                onerror="handleSignatureError(this)" />
                            <div class="image-hover-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50 text-white fw-bold text-center fs-7" 
                                style="opacity: 0; transition: opacity 0.3s ease; font-size: 10px; line-height: 1.1; pointer-events: none;">
                                Update E-Sign
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm d-none upload-btn" data-bs-toggle="modal" data-bs-target="#signatureModal" data-empno="' . $empNo . '">
                            Upload E-Sign
                        </button>
                    </div>';
            })
            ->rawColumns(['ALL', 'upload'])
            ->make(true);
    }

    public function uploadSignature(Request $request)
    {
        $request->validate([
            'empno' => 'required|string',
            'image' => [
                'required', 'image', 'mimes:png', 'max:2048',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value) {
                        $empNo = trim($request->input('empno'));
                        $filenameWithoutExt = pathinfo($value->getClientOriginalName(), PATHINFO_FILENAME);

                        if ($filenameWithoutExt !== $empNo) {
                            $fail("The uploaded image '{$filenameWithoutExt}' does not match the Employee Number '{$empNo}'.");
                        }
                    }
                },
            ],
        ]);

        $empNo = trim($request->input('empno'));
        $file  = $request->file('image');

        $extension   = $file->getClientOriginalExtension();
        $newFileName = $empNo . '.' . $extension;

        // Define paths and endpoints
        $rapidXFolder   = base_path('../RapidX_E-Signature');
        $rapidFolder    = 'http://rapid/rapidx-api/api/uploading_image.php';
        $systemoneFolder = 'http://systemone/systemone-api/api/hris_esignature/uploading_image.php';

        try {
            // 1. Save file locally
            $file->move($rapidXFolder, $newFileName);
            $savedFilePath = $rapidXFolder . '/' . $newFileName;
            $fileContents  = file_get_contents($savedFilePath);

            // 2. Upload to Rapid API
            $rapidResponse = Http::timeout(15)
                ->withoutVerifying()
                ->attach('file', $fileContents, $newFileName)
                ->attach('empno', $empNo)
                ->post($rapidFolder);

            // 3. Upload to SystemOne API
            $systemoneResponse = Http::timeout(15)
                ->withoutVerifying()
                ->attach('file', $fileContents, $newFileName)
                ->attach('empno', $empNo)
                ->post($systemoneFolder);

            // Parse responses
            $rapidSuccess     = $rapidResponse->successful();
            $systemoneSuccess = $systemoneResponse->successful();

            $rapidData     = $rapidResponse->json() ?? $rapidResponse->body();
            $systemoneData = $systemoneResponse->json() ?? $systemoneResponse->body();

            // Determine aggregate status
            if ($rapidSuccess && $systemoneSuccess) {
                $status  = 'success';
                $message = 'File saved locally and transferred to both remote servers successfully.';
                $httpCode = 200;
            } elseif ($rapidSuccess || $systemoneSuccess) {
                $status  = 'partial_success';
                $message = 'File saved locally, but one of the remote servers failed.';
                $httpCode = 207; // 207 Multi-Status or 200 depending on preference
            } else {
                $status  = 'error';
                $message = 'File saved locally, but both remote server uploads failed.';
                $httpCode = 502; // 502 Bad Gateway / Upstream failure
            }

            return response()->json([
                'status'     => $status,
                'message'    => $message,
                'local_path' => $savedFilePath,
                'responses'  => [
                    'rapid' => [
                        'status_code' => $rapidResponse->status(),
                        'successful'  => $rapidSuccess,
                        'data'        => $rapidData,
                    ],
                    'systemone' => [
                        'status_code' => $systemoneResponse->status(),
                        'successful'  => $systemoneSuccess,
                        'data'        => $systemoneData,
                    ],
                ],
            ], $httpCode);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to process file upload: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'emp_no' => 'required|string',
            'image'  => ['required', 'image', 'mimes:jpg,png',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value) {
                        $empNo = trim($request->input('emp_no'));
                        // Extract filename without extension
                        $filenameWithoutExt = pathinfo($value->getClientOriginalName(), PATHINFO_FILENAME);

                        if ($filenameWithoutExt !== $empNo) {
                            $fail("The uploaded image '{$filenameWithoutExt}' does not match the Employee Number '{$empNo}'.");
                        }
                    }
                },
            ],
        ]);

        $empNo = trim($request->input('emp_no'));
        $file  = $request->file('image');

        $extension   = $file->getClientOriginalExtension();
        $newFileName = $empNo . '.' . $extension;

        $systemoneFolder = 'http://systemone/systemone-api/api/hris_id/uploading_image.php';

        try {
            $response = Http::timeout(15)
                ->withoutVerifying()
                ->attach(
                    'file',
                    file_get_contents($file->getRealPath()),
                    $newFileName
                )
                ->attach('emp_no', $empNo)
                ->post($systemoneFolder);

            $statusCode   = $response->status();
            $responseData = $response->json();
            $rawBody      = $response->body();

            if ($response->successful()) {
                return response()->json([
                    'status'          => 'success',
                    'message'         => 'File transferred to remote server successfully.',
                    'remote_response' => $responseData,
                ], 200);
            }

            return response()->json([
                'status'          => 'error',
                'message'         => 'Remote server returned an error.',
                'status_code'     => $statusCode,
                'remote_response' => $responseData ? $responseData : $rawBody,
            ], $statusCode);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to process file upload: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function bulkUploadImage(Request $request)
    {
        // 1. Validate incoming images
        $request->validate([
            'image'   => 'required|array|min:1|max:10',
            'image.*' => 'required|image|mimes:jpg,jpeg,png',
        ]);

        // 2. Fetch all valid active employee numbers into a lookup map
        $validEmpNos = SystemOneHrisEmployeeInfo::where('EmpStatus', '1')
            ->pluck('EmpNo')
            ->map(function ($emp) {
                return trim($emp);
            })
            ->flip()
            ->toArray();

        // 3. Collect missing/invalid employee numbers
        $invalidEmpNos = [];
        $filesToUpload = [];

        foreach ($request->file('image') as $file) {
            $originalName = $file->getClientOriginalName();
            $empNo        = trim(pathinfo($originalName, PATHINFO_FILENAME));

            if (!isset($validEmpNos[$empNo])) {
                $invalidEmpNos[] = $empNo;
            } else {
                $filesToUpload[] = [
                    'file'          => $file,
                    'originalName'  => $originalName,
                    'empNo'         => $empNo,
                ];
            }
        }

        // 4. Return error listing the exact missing Employee Number(s)
        if (!empty($invalidEmpNos)) {
            $uniqueInvalid = array_values(array_unique($invalidEmpNos));
            $missingList   = implode(', ', $uniqueInvalid);

            return response()->json([
                'status'          => 'error',
                'message'         => "The following Employee is not registered: {$missingList}.",
                'invalid_emp_nos' => $uniqueInvalid,
            ], 422);
        }

        // 5. Upload files if all Employee Numbers exist
        $systemoneFolder = 'http://systemone/systemone-api/api/hris_id/uploading_image.php';
        $uploaded        = [];

        try {
            foreach ($filesToUpload as $item) {
                $file         = $item['file'];
                $originalName = $item['originalName'];
                $empNo        = $item['empNo'];

                $response = Http::timeout(15)
                    ->withoutVerifying()
                    ->attach(
                        'file',
                        file_get_contents($file->getRealPath()),
                        $originalName
                    )
                    ->attach('emp_no', $empNo)
                    ->post($systemoneFolder);

                if (!$response->successful()) {
                    $statusCode   = $response->status();
                    $responseData = $response->json();
                    $rawBody      = $response->body();

                    return response()->json([
                        'status'          => 'error',
                        'message'         => "Failed uploading for Employee No: {$empNo} ({$originalName}). Remote server returned HTTP {$statusCode}.",
                        'status_code'     => $statusCode,
                        'remote_response' => $responseData ?: $rawBody,
                    ], $statusCode);
                }

                $uploaded[] = [
                    'filename' => $originalName,
                    'emp_no'   => $empNo,
                ];
            }

            return response()->json([
                'status'   => 'success',
                'message'  => 'All files transferred successfully to remote server.',
                'uploaded' => $uploaded,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to process bulk file upload: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function bulkUploadSignature(Request $request)
    {
        // 1. Validate signature file constraints
        $request->validate([
            'signature'   => 'required|array|min:1|max:10',
            'signature.*' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        // 2. Combine active employees and subcontractors into a lookup map
        $employees = SystemOneHrisEmployeeInfo::select('EmpNo')->where('EmpStatus', '1');
        $subcons   = SystemOneSubcon::select('EmpNo')->where('EmpStatus', '1');

        $validEmpNos = $employees->union($subcons)
            ->get()
            ->pluck('EmpNo')
            ->map(function ($emp) {
                return trim($emp);
            })
            ->flip()
            ->toArray();

        // 3. Pre-validate selected signatures against active employee/subcon database records
        $invalidEmpNos = [];
        $filesToUpload = [];

        foreach ($request->file('signature') as $file) {
            $originalName = $file->getClientOriginalName();
            $empNo        = trim(pathinfo($originalName, PATHINFO_FILENAME));

            if (!isset($validEmpNos[$empNo])) {
                $invalidEmpNos[] = $empNo;
            } else {
                $filesToUpload[] = [
                    'file'         => $file,
                    'originalName' => $originalName,
                    'empNo'        => $empNo,
                ];
            }
        }

        // 4. Halt execution if any selected Employee No does not exist in DB
        if (!empty($invalidEmpNos)) {
            $uniqueInvalid = array_values(array_unique($invalidEmpNos));
            $missingList   = implode(', ', $uniqueInvalid);

            return response()->json([
                'status'          => 'error',
                'message'         => "The following Employee is not registered: {$missingList}.",
                'invalid_emp_nos' => $uniqueInvalid,
            ], 422);
        }

        // 5. Proceed with saving and uploading files
        $rapidXFolder    = base_path('../RapidX_E-Signature');
        $rapidFolder     = 'http://rapid/rapidx-api/api/uploading_image.php';
        $systemoneFolder = 'http://systemone/systemone-api/api/hris_esignature/uploading_image.php';

        $uploadedCount = 0;
        $errors        = [];

        try {
            foreach ($filesToUpload as $item) {
                $file         = $item['file'];
                $empNo        = $item['empNo'];
                $extension    = $file->getClientOriginalExtension();
                $newFileName  = $empNo . '.' . $extension;

                // Save file locally to base path
                $file->move($rapidXFolder, $newFileName);
                $savedFilePath = $rapidXFolder . '/' . $newFileName;

                // Upload to Rapid folder API
                Http::timeout(15)
                    ->withoutVerifying()
                    ->attach(
                        'file',
                        file_get_contents($savedFilePath),
                        $newFileName
                    )
                    ->attach('empno', $empNo)
                    ->post($rapidFolder);

                // Upload to SystemOne folder API
                $response = Http::timeout(15)
                    ->withoutVerifying()
                    ->attach(
                        'file',
                        file_get_contents($savedFilePath),
                        $newFileName
                    )
                    ->attach('empno', $empNo)
                    ->post($systemoneFolder);

                if ($response->successful()) {
                    $uploadedCount++;
                } else {
                    $statusCode = $response->status();
                    $errors[]   = "Failed uploading signature for Emp No: {$empNo} (HTTP {$statusCode}).";
                }
            }

            if (!empty($errors)) {
                return response()->json([
                    'status'  => 'partial_success',
                    'message' => "Uploaded {$uploadedCount} of " . count($filesToUpload) . " signatures successfully. Some errors occurred.",
                    'errors'  => $errors,
                ], 207);
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'All e-signatures uploaded and transferred successfully.',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to process bulk signature upload: ' . $e->getMessage(),
            ], 500);
        }
    }
    
}