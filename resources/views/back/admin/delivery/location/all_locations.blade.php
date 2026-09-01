@extends('back.admin.master')
@section('content')
<div class="page-content">
   <!--breadcrumb-->
   <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
      <div class="breadcrumb-title pe-3">Locations <span class="badge bg-success ms-2" style="font-size: 13px;">{{ count($locations) }}</span></div>
      <div class="ms-auto">
         <div class="btn-group">
            <a href="{{ route('add.location') }}" class="btn btn-primary">Add Location</a> 				 
         </div>
      </div>
   </div>
   <!--end breadcrumb-->
   <hr/>
   <div class="card">
      <div class="card-body">
         <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered" style="width:100%">
               <thead>
                  <tr>
                     <th>S/N</th>
                     <th>Region</th>
                     <th>Institution</th>
                     <th>Location (Non-Student)</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  @foreach($locations as $key => $item)		
                  <tr>
                     <td> {{ $key+1 }} </td>
                     <td> {{ $item['region']['region_name'] ?? 'N/A' }}</td>
                     <td> {{ $item['district']['district_name'] ?? 'N/A' }}</td>
                     <td> {{ $item->location_name }}</td>
                     <td>
                        <a href="{{ route('edit.location', $item->id) }}" class="btn btn-info">Edit</a>
                        <a href="{{ route('delete.location', $item->id) }}" class="btn btn-danger" id="delete">Delete</a>
                     </td>
                  </tr>
                  @endforeach
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>
@endsection
