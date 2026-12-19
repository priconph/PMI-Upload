@php
    session_start();
    $layout = 'layouts.layout';
    
@endphp

@section('title', 'Upload')
@extends('layouts.layout')

@section('content_page')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    .image-hover-container:hover {
        cursor: pointer;
    }

    .image-hover-container:hover .img-blur-target {
        filter: blur(4px);            /* Blurs the image */
        transform: scale(0.9);        /* Zooms out the image */
        hover: cursor-pointer;
    }
    .image-hover-container:hover .image-hover-overlay {
        opacity: 1 !important;
    }

    .bg-skyblue {
        background-color: #87CEEB; /* Standard sky blue */
        color: #000000; /* Optional: ensures text is readable against the bright background */
    }
</style>
    <div class="p-4">
        <!-- Tab Navigation -->
        <ul class="nav nav-tabs mb-3" id="userTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab" aria-controls="settings" aria-selected="false">
                    e-Signature
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab" aria-controls="users" aria-selected="true">
                    Employee ID
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="userTabContent">
            <div class="tab-pane fade" id="users" role="tabpanel" aria-labelledby="users-tab">
                <div class="card p-4">
                    <div class="card-body table-responsive p-0">
                        <div>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bulkImageModal">
                                Upload Image (Multiple)
                            </button>
                        </div>
                        <table id="tableImage" class="table table-hover table-bordered text-nowrap">
                            <thead>
                                <tr>
                                    <th>Employee No</th>
                                    <th>Name</th>
                                    <th class="text-center">Picture</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Table rows go here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Additional Tab Example -->
            <div class="tab-pane fade show active" id="settings" role="tabpanel" aria-labelledby="settings-tab">
                <div class="card p-4">
                    <div class="card-body table-responsive p-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bulkSignatureModal">
                                Upload Signature (Multiple)
                            </button>

                            <div class="d-flex flex-column gap-1">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle bg-success d-inline-block" style="width: 20px; height: 20px;"></span>
                                    <small class="fw-semibold">With Signature</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle bg-danger d-inline-block" style="width: 20px; height: 20px;"></span>
                                    <small class="fw-semibold">No Signature</small>
                                </div>
                            </div>
                        </div>
                        <table id="tableSignature" class="table table-hover table-bordered text-nowrap">
                            <thead>
                                <tr>
                                    <th>Employee No</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th class="text-center">Signature</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Table rows go here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="newImageModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="imageForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="modal-header">
                        <h5 class="modal-title" id="newImageModalLabel">Upload New Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <div class="modal-body">
                        <div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
                            <div>
                                <strong>Note:</strong> Please process each picture by saving the image as the respective Employee Number (ex. V084.jpg).
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="emp_no" class="form-label mb-1">Employee No.</label>
                            <input type="text" class="form-control" name="emp_no" id="emp_no" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label mb-1">Select Image File</label>
                            <input type="file" class="form-control" name="image" id="image" accept="image/*" required>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Bulk Image Modal -->
    <div class="modal fade" id="bulkImageModal" tabindex="-1" aria-labelledby="newImageModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="imageFormBulk" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="modal-header">
                        <h5 class="modal-title" id="newImageModalLabel">Upload New Images</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <div class="modal-body">
                        <div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
                            <div>
                                <strong>Note:</strong> Please process each picture by saving the image as the respective Employee Number (ex. V084.jpg).
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label mb-1">Select Image Files</label>
                            <input type="file" class="form-control" name="image[]" accept="image/png, image/jpeg, image/jpg" multiple required>
                            <span class="text-danger">Limit: 10 images</span>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk E-Sign Modal -->
    <div class="modal fade" id="bulkSignatureModal" tabindex="-1" aria-labelledby="newSignatureModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="signatureFormBulk" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="modal-header">
                        <h5 class="modal-title" id="newSignatureModalLabel">Upload New E-Sign</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <div class="modal-body">

                        <div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
                            <div>
                                <strong>Note:</strong> Please process each signature by removing its background and saving the image as the respective Employee Number (ex. V084.png).
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label mb-1">Select Signature Files</label>
                            <input type="file" class="form-control" id="signatureInput" name="signature[]" accept="image/png, image/jpeg, image/jpg" multiple required>
                            <span class="text-danger">Limit: 10 images</span>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Signature Modal -->
    <div class="modal fade" id="signatureModal" tabindex="-1" aria-labelledby="newImageModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="signatureForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="modal-header">
                        <h5 class="modal-title" id="newImageModalLabel">Upload New E-Sign</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <div class="modal-body">
                        <div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
                            <div>
                                <strong>Note:</strong> Please process each signature by removing its background and saving the image as the respective Employee Number (ex. V084.png).
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="empno" class="form-label mb-1">Employee No.</label>
                            <input type="text" class="form-control" name="empno" id="empno" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label mb-1">Select E-Sign File</label>
                            <input type="file" class="form-control" name="image" id="image" accept="image/*" required>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('js_content')
    <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
    <script type="text/javascript">

       function handleSignatureBadgeError(img, badgeId) {
            const $img = $(img);     
            const fallbackSrc = $img.attr('data-fallback');
            const $badge = $('#' + badgeId); // Direct lookup gamit ang unique ID

            // Subukan ang uppercase .PNG kung nag-fail ang lowercase .png
            if (fallbackSrc && $img.attr('src') !== fallbackSrc) {
                $img.removeAttr('data-fallback'); // Linisin para iwas infinite loop

                const cleanFallback = fallbackSrc.split('?')[0];
                const freshPngUrl = cleanFallback + '?v=' + new Date().getTime();

                $img.attr('src', freshPngUrl);
            } else {
                // Kapag nag-fail pareho (.png at .PNG), gawing PULA (Not Found)
                $badge.removeClass('bg-secondary').addClass('bg-danger');
            }
        }

        function handleBadgeSuccess(img, badgeId) {
            // Direct lookup gamit ang unique ID
            const $badge = $('#' + badgeId);

            // Gawing BERDE (Found) ang badge status
            $badge.removeClass('bg-secondary bg-danger').addClass('bg-success');
        }

        function handleSignatureError(img) {
            const $img = $(img);
            const $wrapper = $img.closest('.emp-image-wrapper');
            const systemoneUrl = $img.attr('data-systemone');
            const rapidUrl = $img.attr('data-rapid');

            // 1. Subukan muna ang SystemOne URL kapag nag-fail ang RapidX
            if (systemoneUrl) {
                $img.removeAttr('data-systemone'); // Alisin para hindi paulit-ulit subukan
                $img.attr('src', systemoneUrl);
                return;
            }

            // 2. Subukan ang Rapid URL kapag nag-fail din ang SystemOne
            if (rapidUrl) {
                $img.removeAttr('data-rapid'); // Alisin para hindi paulit-ulit subukan
                $img.attr('src', rapidUrl);
                return;
            }

            // 3. Kapag LAHAT nag-fail (walang nahanap na E-Signature sa tatlong system):
            if ($wrapper.length) {
                // Itago ang image container/overlay
                $wrapper.find('.image-hover-container').addClass('d-none');

                // Ipakita ang Upload E-Sign button
                $wrapper.find('.upload-btn').removeClass('d-none');
            }
        }

        //E-Signature Image Error Handling
        function handleImageError(img) {
            const fallbackUrl = img.getAttribute('data-fallback');
            const wrapper = img.closest('.emp-image-wrapper');

            // Step 1: Subukan muna ang PNG fallback kung hindi pa ito nasusubukan
            if (fallbackUrl && img.src !== fallbackUrl) {
                img.src = fallbackUrl;
                img.removeAttribute('data-fallback'); // Alisin para hindi mag-looping error
                return;
            }

            // Step 2: Kapag nag-fail din ang PNG (walang image na mahanap)
            if (wrapper) {
                // Itago ang buong container ng image at hover overlay
                const container = wrapper.querySelector('.image-hover-container');
                if (container) {
                    container.classList.add('d-none');
                }

                // Ipakita ang "Upload Image" button sa pag-remove ng 'd-none'
                const uploadBtn = wrapper.querySelector('.upload-btn');
                if (uploadBtn) {
                    uploadBtn.classList.remove('d-none');
                }
            }
        }

        $(document).ready(function () {

            $('#signatureInput').on('change', function () {
                var maxFiles = 10;
                if (this.files.length > maxFiles) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Too Many Files Selected',
                        text: 'You can only upload a maximum of ' + maxFiles + ' signatures at a time.',
                        confirmButtonColor: '#3085d6'
                    });

                    $(this).val(''); // Reset input selection
                }
            });

            $('#signatureFormBulk').on('submit', function (e) {
                e.preventDefault();

                var formData = new FormData(this);

                Swal.fire({
                    title: 'Uploading...',
                    text: 'Please wait while we save and transfer the signatures.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('bulk.signature.upload') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        $('#bulkSignatureModal').modal('hide');
                        $('#signatureFormBulk')[0].reset();

                        Swal.fire({
                            icon: 'success',
                            title: 'Uploaded Successfully!',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            if ($.fn.DataTable.isDataTable('#tableSignature')) {
                                $('#tableSignature').DataTable().ajax.reload(null, false);
                            }
                        });
                    },
                    error: function (xhr) {
                        var errorMessage = 'Something went wrong. Please try again.';

                        if (xhr.status === 422 && xhr.responseJSON) {
                            if (xhr.responseJSON.errors) {
                                var errors = xhr.responseJSON.errors;
                                var firstKey = Object.keys(errors)[0];
                                errorMessage = errors[firstKey][0];
                            } else if (xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Upload Failed',
                            text: errorMessage,
                            confirmButtonColor: '#d33'
                        });
                    }
                });
            });

            $('#imageInput').on('change', function () {
                var maxFiles = 10;
                if (this.files.length > maxFiles) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Too Many Files Selected',
                        text: 'You can only upload a maximum of ' + maxFiles + ' images at a time.',
                        confirmButtonColor: '#3085d6'
                    });

                    $(this).val('');
                }
            });
              
            $('#imageFormBulk').on('submit', function (e) {
                e.preventDefault();

                var formData = new FormData(this);

                Swal.fire({
                    title: 'Uploading...',
                    text: 'Please wait while we save the images.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('bulk.image.upload') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        $('#bulkImageModal').modal('hide');
                        $('#imageFormBulk')[0].reset();

                        Swal.fire({
                            icon: 'success',
                            title: 'Uploaded Successfully!',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            if ($.fn.DataTable.isDataTable('#tableImage')) {
                                $('#tableImage').DataTable().ajax.reload(null, false);
                            }
                        });
                    },
                    error: function (xhr) {
                        var errorMessage = 'Something went wrong. Please try again.';

                        if (xhr.status === 422 && xhr.responseJSON) {
                            if (xhr.responseJSON.errors) {
                                var errors = xhr.responseJSON.errors;
                                var firstKey = Object.keys(errors)[0];
                                errorMessage = errors[firstKey][0];
                            } else if (xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Upload Failed',
                            text: errorMessage,
                            confirmButtonColor: '#d33'
                        });
                    }
                });
            });

            $("#tableImage").DataTable({
                "serverSide": false,
                "responsive": true,
                "order": [[0, 'desc']], 
                "language": {
                    "info": "Showing _START_ to _END_ of _TOTAL_ User Records",
                    "lengthMenu": "Show _MENU_User Records",
                },
                "ajax": {
                    "url": "{{ route('view_image') }}",
                    "type": "GET",
                },
                "columns": [
                    { 
                        "data": "EmpNo", 
                        "defaultContent": "-" 
                    },
                    { 
                        "data": "full_name", 
                        "name": "LastName",
                        "defaultContent": "-" 
                    },
                    { 
                        "data": "image", 
                        "defaultContent": "-",
                        "className": "text-center"
                    }
                ]
            });

            $("#tableSignature").DataTable({
                "serverSide": false,
                "responsive": true,
                "order": [[0, 'desc']], 
                "language": {
                    "info": "Showing _START_ to _END_ of _TOTAL_ User Records",
                    "lengthMenu": "Show _MENU_User Records",
                },
                "ajax": {
                    "url": "{{ route('view_signature') }}",
                    "type": "GET",
                },
                "columns": [
                    { 
                        "data": "EmpNo", 
                        "defaultContent": "-" 
                    },
                    { 
                        "data": "full_name", 
                        "name": "LastName",
                        "defaultContent": "-" 
                    },
                    { 
                        "data": "ALL", 
                        "defaultContent": "-" 
                    },
                    { 
                        "data": "upload", 
                        "defaultContent": "-", 
                        "className": "text-center bg-info" 
                    }
                ]
            });

            $('#signatureModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget); 
                
                var empNo = button.data('empno'); 
                
                $('#empno').val(empNo);

                // // Reset preview states
                // $('#previewTitle').text('Current E-Signature');
                // $('#signaturePreview').hide().attr('src', '');
                // $('#noPreviewText').text('Loading signature...').show();

                // // Fetch existing image via AJAX
                // $.ajax({
                //     url: "{{ route('signature.preview') }}",
                //     type: "GET",
                //     data: { emp_no: empNo },
                //     success: function (response) {
                //         if (response.has_image) {
                //             $('#signaturePreview').attr('src', response.src).show();
                //             $('#noPreviewText').hide();
                //         } else {
                //             $('#noPreviewText').text('No existing signature found').show();
                //         }
                //     },
                //     error: function () {
                //         $('#noPreviewText').text('No existing signature found').show();
                //     }
                // });
            });

            $('#signatureForm').on('submit', function (e) {
                e.preventDefault();

                var formData = new FormData(this);

                Swal.fire({
                    title: 'Uploading...',
                    text: 'Please wait while we save the signature image.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('signature.upload') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        // Isara ang Bootstrap Modal
                        $('#signatureModal').modal('hide');

                        // I-reset ang file input
                        $('#signatureForm')[0].reset();

                        // Magpakita ng Success SweetAlert
                        Swal.fire({
                            icon: 'success',
                            title: 'Uploaded Successfully!',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            // I-reload ang DataTables para lumabas agad ang bagong image
                            if ($.fn.DataTable.isDataTable('#tableSignature')) {
                                $('#tableSignature').DataTable().ajax.reload(null, false);
                            }
                        });
                    },
                    error: function (xhr) {
                        var errorMessage = 'Something went wrong. Please try again.';

                        if (xhr.status === 422 && xhr.responseJSON) {
                            if (xhr.responseJSON.errors) {
                                var errors = xhr.responseJSON.errors;
                                var firstKey = Object.keys(errors)[0];
                                errorMessage = errors[firstKey][0];
                            } else if (xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                    
                        Swal.fire({
                            icon: 'error',
                            title: 'Upload Failed',
                            text: errorMessage,
                            confirmButtonColor: '#d33'
                        });
                    }
                });
            });
                
            $('#imageModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget); 
                
                var empNo = button.data('empno'); 
                
                $('#emp_no').val(empNo);
            });

            $('#imageForm').on('submit', function (e) {
                e.preventDefault();

                var formData = new FormData(this);

                Swal.fire({
                    title: 'Uploading...',
                    text: 'Please wait while we save the image.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('image.upload') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        // Isara ang Bootstrap Modal
                        $('#imageModal').modal('hide');

                        // I-reset ang file input
                        $('#imageForm')[0].reset();

                        // Magpakita ng Success SweetAlert
                        Swal.fire({
                            icon: 'success',
                            title: 'Uploaded Successfully!',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            // I-reload ang DataTables para lumabas agad ang bagong image
                            if ($.fn.DataTable.isDataTable('#tableImage')) {
                                $('#tableImage').DataTable().ajax.reload(null, false);
                            }
                        });
                    },
                    error: function (xhr) {

                        var errorMessage = 'Something went wrong. Please try again.';

                        if (xhr.status === 422 && xhr.responseJSON) {
                            if (xhr.responseJSON.errors) {
                                var errors = xhr.responseJSON.errors;
                                var firstKey = Object.keys(errors)[0];
                                errorMessage = errors[firstKey][0];
                            } else if (xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Upload Failed',
                            text: errorMessage,
                            confirmButtonColor: '#d33'
                        });
                    }
                });
            });

            $('#image').on('change', function (e) {
                var file = e.target.files[0];

                if (file) {
                    var reader = new FileReader();

                    reader.onload = function (e) {
                        $('#previewTitle').text('New File Preview');
                        $('#signaturePreview').attr('src', e.target.result).show();
                        $('#noPreviewText').hide();
                    };

                    reader.readAsDataURL(file);
                }
            });

        });

    </script>
@endsection