@extends('back.admin.master')
@section('content')
<div class="page-content">
   <!--breadcrumb-->
   <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
      <div class="breadcrumb-title pe-3 d-flex align-items-center flex-wrap gap-2">
         <span>Halls</span>
         <span class="badge bg-secondary" style="font-size: 12.5px;" title="Total Halls & Residences">Total: {{ count($city) }}</span>
         <span class="badge bg-success" style="font-size: 12.5px;" title="Resident Halls"><i class="fa fa-building me-1"></i>Resident: {{ $residentCount ?? $city->where('residence_type', 'resident')->count() }}</span>
         <span class="badge bg-info text-dark" style="font-size: 12.5px;" title="Non-Resident Residences & Hostels"><i class="fa fa-home me-1"></i>Non-Resident: {{ $nonResidentCount ?? $city->where('residence_type', 'non-resident')->count() }}</span>
      </div>
      <div class="ms-auto">
         <div class="btn-group">
            <a href="{{ route('add.hall') }}" class="btn btn-primary">Add Hall</a> 				 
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
                     <th>Region </th>
                     <th>Institution</th>
                     <th>Hall / Residence</th>
                     <th>Type</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  @foreach($city as $key => $item)		
                  <tr>
                     <td> {{ $key+1 }} </td>
                     <td> {{ $item['region']['region_name'] }}</td>
                     <td> {{ $item['district']['district_name'] }}</td>
                     <td> {{ $item->city }}</td>
                     <td>
                        @if($item->residence_type === 'non-resident')
                           <span class="badge bg-info text-dark" style="font-size: 11px; font-weight: 600;">Non-Resident</span>
                        @else
                           <span class="badge bg-success text-white" style="font-size: 11px; font-weight: 600;">Resident</span>
                        @endif
                     </td>
                     <td>
                        <a href="{{ route('edit.hall',$item->id) }}" class="btn btn-info">Edit</a>
                        <a href="{{ route('delete.hall',$item->id) }}" class="btn btn-danger" id="delete" >Delete</a>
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