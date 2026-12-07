@extends('back.admin.master')
@section('content')
@php
    $activeRequests = $requests->filter(fn ($req) => $req->status !== 'sourced')->values();
    $sourcedRequests = $requests->filter(fn ($req) => $req->status === 'sourced')->values();
@endphp
<div class="page-content">
   <!--breadcrumb-->
   <div class="page-breadcrumb d-flex align-items-center mb-3">
      <div class="breadcrumb-title pe-3">Custom Item Requests</div>
      <div class="ms-auto">
         <button type="button" id="btnBulkDelete" class="btn btn-danger btn-sm" style="display: none;">
            <i class="bx bx-trash"></i> Delete Selected (<span id="selectedCount">0</span>)
         </button>
      </div>
   </div>
   <!--end breadcrumb-->
   <hr/>

   <form id="bulkDeleteForm" action="{{ route('admin.lifestyle.requests.bulk_delete') }}" method="POST">
      @csrf
      <div class="card">
         <div class="card-body">
            <div class="table-responsive">
               <table id="example" class="table table-striped table-bordered" style="width:100%">
                  <thead>
                     <tr>
                        <th style="width: 40px; text-align: center;">
                           <input class="form-check-input" type="checkbox" id="selectAll">
                        </th>
                        <th>S/N</th>
                        <th>User Info</th>
                        <th>Product Name</th>
                        <th>Special Note</th>
                        <th>Status</th>
                        <th>Admin Response</th>
                        <th>Action</th>
                     </tr>
                  </thead>
                  <tbody>
                   @foreach ($activeRequests as $key => $itemRequest)
                       <tr>
                           <td style="text-align: center;">
                              <input class="form-check-input select-item select-item-active" type="checkbox" name="ids[]" value="{{ $itemRequest->id }}">
                           </td>
                           <td>{{ $key+1 }}</td>
                           <td>
                               @if ($itemRequest->user)
                                   <strong>{{ $itemRequest->user->name }}</strong><br/>
                                   <span class="text-muted" style="font-size: 11px;">{{ $itemRequest->user->email }}</span>
                               @else
                                   <span class="text-muted">Guest / Unknown</span>
                               @endif
                               @if ($itemRequest->created_at)
                                   <div class="text-muted mt-1" style="font-size: 11px;">
                                       <i class="bx bx-calendar me-1"></i>{{ $itemRequest->created_at->format('d F Y, h:i A') }}
                                   </div>
                               @endif
                           </td>
                           <td>
                               <strong>{{ $itemRequest->product_name }}</strong>
                               <span class="badge rounded-pill bg-info text-dark ms-1" title="Requested Quantity">Qty: {{ $itemRequest->quantity }}</span>
                           </td>
                           <td style="max-width: 200px; white-space: normal;">{{ $itemRequest->special_note ?? 'N/A' }}</td>
                           <td>
                               @if ($itemRequest->status == 'submitted')
                                   <span class="badge bg-secondary">Submitted</span>
                               @elseif ($itemRequest->status == 'under_review')
                                   <span class="badge bg-warning text-dark">Under Review</span>
                               @elseif ($itemRequest->status == 'unavailable')
                                   <span class="badge bg-danger">Unavailable</span>
                               @endif
                           </td>
                           <td style="max-width: 200px; white-space: normal;">{{ $itemRequest->admin_response ?? 'No response yet.' }}</td>
                           <td>
                               <!-- Response form modal trigger -->
                               <button type="button" class="btn btn-primary btn-sm me-1" data-bs-toggle="modal" data-bs-target="#respondModal{{ $itemRequest->id }}" title="Respond">
                                   Respond
                               </button>

                               <!-- Delete Single Item -->
                               <a href="{{ route('admin.lifestyle.requests.delete', $itemRequest->id) }}" class="btn btn-danger btn-sm" id="delete" title="Delete">
                                   <i class="bx bx-trash"></i>
                               </a>
                           </td>
                       </tr>
                   @endforeach
                  </tbody>
               </table>
            </div>
         </div>
      </div>

      @if ($sourcedRequests->isNotEmpty())
      <div class="card mt-3">
         <div class="card-header bg-light d-flex align-items-center justify-content-between"
              data-bs-toggle="collapse"
              data-bs-target="#sourcedRequestsCollapse"
              aria-expanded="false"
              aria-controls="sourcedRequestsCollapse"
              style="cursor: pointer;">
            <div class="d-flex align-items-center gap-2">
               <i class="bx bx-check-circle text-success fs-5"></i>
               <span class="fw-semibold">Sourced Requests</span>
               <span class="badge rounded-pill bg-success">{{ $sourcedRequests->count() }}</span>
               <span class="text-muted small d-none d-sm-inline">Click to view sourced items</span>
            </div>
            <i id="sourcedChevron" class="bx bx-chevron-down fs-4 text-muted" style="transition: transform 0.2s ease;"></i>
         </div>
         <div id="sourcedRequestsCollapse" class="collapse">
            <div class="card-body">
               <div class="table-responsive">
                  <table class="table table-striped table-bordered mb-0" style="width:100%">
                     <thead>
                        <tr>
                           <th style="width: 40px; text-align: center;">
                              <input class="form-check-input" type="checkbox" id="selectAllSourced">
                           </th>
                           <th>S/N</th>
                           <th>User Info</th>
                           <th>Product Name</th>
                           <th>Special Note</th>
                           <th>Status</th>
                           <th>Admin Response</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                      @foreach ($sourcedRequests as $key => $itemRequest)
                          <tr>
                              <td style="text-align: center;">
                                 <input class="form-check-input select-item select-item-sourced" type="checkbox" name="ids[]" value="{{ $itemRequest->id }}">
                              </td>
                              <td>{{ $key+1 }}</td>
                              <td>
                                  @if ($itemRequest->user)
                                      <strong>{{ $itemRequest->user->name }}</strong><br/>
                                      <span class="text-muted" style="font-size: 11px;">{{ $itemRequest->user->email }}</span>
                                  @else
                                      <span class="text-muted">Guest / Unknown</span>
                                  @endif
                                  @if ($itemRequest->created_at)
                                      <div class="text-muted mt-1" style="font-size: 11px;">
                                          <i class="bx bx-calendar me-1"></i>{{ $itemRequest->created_at->format('d F Y, h:i A') }}
                                      </div>
                                  @endif
                              </td>
                              <td>
                                  <strong>{{ $itemRequest->product_name }}</strong>
                                  <span class="badge rounded-pill bg-info text-dark ms-1" title="Requested Quantity">Qty: {{ $itemRequest->quantity }}</span>
                              </td>
                              <td style="max-width: 200px; white-space: normal;">{{ $itemRequest->special_note ?? 'N/A' }}</td>
                              <td>
                                  <span class="badge bg-success">Sourced</span>
                              </td>
                              <td style="max-width: 200px; white-space: normal;">{{ $itemRequest->admin_response ?? 'No response yet.' }}</td>
                              <td>
                                  <button type="button" class="btn btn-primary btn-sm me-1" data-bs-toggle="modal" data-bs-target="#respondModal{{ $itemRequest->id }}" title="Respond">
                                      Respond
                                  </button>

                                  <a href="{{ route('admin.lifestyle.requests.delete', $itemRequest->id) }}" class="btn btn-danger btn-sm" id="delete" title="Delete">
                                      <i class="bx bx-trash"></i>
                                  </a>
                              </td>
                          </tr>
                      @endforeach
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
      @endif
   </form>

   {{-- Separate Response Modals & Forms outside the main bulk form/tables to avoid nested form issues --}}
   @foreach ($requests as $itemRequest)
      <form id="respondForm{{ $itemRequest->id }}" action="{{ route('admin.lifestyle.requests.respond') }}" method="POST" style="display: none;">
          @csrf
          <input type="hidden" name="id" value="{{ $itemRequest->id }}">
      </form>

      <div class="modal fade" id="respondModal{{ $itemRequest->id }}" tabindex="-1" aria-labelledby="respondModalLabel{{ $itemRequest->id }}" aria-hidden="true">
          <div class="modal-dialog">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title" id="respondModalLabel{{ $itemRequest->id }}">Respond to Request</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                      <div class="mb-3">
                          <label class="form-label">Product Name</label>
                          <input type="text" class="form-control" value="{{ $itemRequest->product_name }}" disabled>
                      </div>
                      <div class="mb-3">
                          <label class="form-label">Request Status</label>
                          <select name="status" class="form-select" form="respondForm{{ $itemRequest->id }}" required>
                              <option value="submitted" {{ $itemRequest->status == 'submitted' ? 'selected' : '' }}>Submitted</option>
                              <option value="under_review" {{ $itemRequest->status == 'under_review' ? 'selected' : '' }}>Under Review</option>
                              <option value="sourced" {{ $itemRequest->status == 'sourced' ? 'selected' : '' }}>Sourced (Available)</option>
                              <option value="unavailable" {{ $itemRequest->status == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                          </select>
                      </div>
                      <div class="mb-3">
                          <label class="form-label">Admin Response Notes</label>
                          <textarea name="admin_response" class="form-control" form="respondForm{{ $itemRequest->id }}" rows="3" placeholder="e.g. Sourced at vendor, ready to order!">{{ $itemRequest->admin_response }}</textarea>
                      </div>
                  </div>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      <button type="submit" form="respondForm{{ $itemRequest->id }}" class="btn btn-primary">Save Response</button>
                  </div>
              </div>
          </div>
      </div>
   @endforeach
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
   function updateBulkDeleteState() {
      var checkedCount = document.querySelectorAll('.select-item:checked').length;
      var btn = document.getElementById('btnBulkDelete');
      var countSpan = document.getElementById('selectedCount');

      if (countSpan) {
         countSpan.textContent = checkedCount;
      }

      if (btn) {
         if (checkedCount > 0) {
            btn.style.display = 'inline-block';
         } else {
            btn.style.display = 'none';
         }
      }
   }

   var selectAll = document.getElementById('selectAll');
   if (selectAll) {
      selectAll.addEventListener('change', function () {
         var items = document.querySelectorAll('.select-item-active');
         items.forEach(function (item) {
            item.checked = selectAll.checked;
         });
         updateBulkDeleteState();
      });
   }

   var selectAllSourced = document.getElementById('selectAllSourced');
   if (selectAllSourced) {
      selectAllSourced.addEventListener('change', function () {
         var items = document.querySelectorAll('.select-item-sourced');
         items.forEach(function (item) {
            item.checked = selectAllSourced.checked;
         });
         updateBulkDeleteState();
      });
   }

   document.addEventListener('change', function (e) {
      if (e.target && e.target.classList.contains('select-item')) {
         if (selectAll) {
            var activeTotal = document.querySelectorAll('.select-item-active').length;
            var activeChecked = document.querySelectorAll('.select-item-active:checked').length;
            selectAll.checked = (activeTotal > 0 && activeTotal === activeChecked);
         }
         if (selectAllSourced) {
            var sourcedTotal = document.querySelectorAll('.select-item-sourced').length;
            var sourcedChecked = document.querySelectorAll('.select-item-sourced:checked').length;
            selectAllSourced.checked = (sourcedTotal > 0 && sourcedTotal === sourcedChecked);
         }
         updateBulkDeleteState();
      }
   });

   var sourcedCollapse = document.getElementById('sourcedRequestsCollapse');
   var sourcedChevron = document.getElementById('sourcedChevron');
   if (sourcedCollapse && sourcedChevron) {
      sourcedCollapse.addEventListener('show.bs.collapse', function () {
         sourcedChevron.style.transform = 'rotate(180deg)';
      });
      sourcedCollapse.addEventListener('hide.bs.collapse', function () {
         sourcedChevron.style.transform = 'rotate(0deg)';
      });
   }

   var btnBulkDelete = document.getElementById('btnBulkDelete');
   if (btnBulkDelete) {
      btnBulkDelete.addEventListener('click', function (e) {
         e.preventDefault();
         var checkedCount = document.querySelectorAll('.select-item:checked').length;
         if (checkedCount === 0) {
            if (typeof Swal !== 'undefined') {
               Swal.fire('No Selection', 'Please select at least one request to delete.', 'info');
            } else {
               alert('Please select at least one request to delete.');
            }
            return;
         }

         if (typeof Swal !== 'undefined') {
            Swal.fire({
               title: 'Are you sure?',
               text: 'Delete ' + checkedCount + ' selected request(s)? This action cannot be undone.',
               icon: 'warning',
               showCancelButton: true,
               confirmButtonColor: '#d33',
               cancelButtonColor: '#6c757d',
               confirmButtonText: 'Yes, delete selected!'
            }).then((result) => {
               if (result.isConfirmed) {
                  document.getElementById('bulkDeleteForm').submit();
               }
            });
         } else {
            if (confirm('Are you sure you want to delete ' + checkedCount + ' selected request(s)?')) {
               document.getElementById('bulkDeleteForm').submit();
            }
         }
      });
   }
});
</script>
@endsection
