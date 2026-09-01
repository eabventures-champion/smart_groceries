@extends('back.admin.master')
@section('content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<div class="page-content">
   <!--breadcrumb-->
   <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
      {{-- <div class="breadcrumb-title pe-3">Edit City </div> --}}
      <div class="ps-3">
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
               <li class="breadcrumb-item"><a href="javascript:history.back();"><i class="bx bx-home-alt">&nbsp;Back</i></a>
               </li>
                <li class="breadcrumb-item active" aria-current="page">Edit Location </li>
            </ol>
         </nav>
      </div>
      <div class="ms-auto">
      </div>
   </div>
   <!--end breadcrumb-->
   <div class="container">
      <div class="main-body">
         <div class="row">
            <div class="col-lg-10">
               <div class="card">
                  <div class="card-body">
                     <form id="myForm" method="post" action="{{ route('update.location') }}">
                        @csrf
                        <input type="hidden" name="id" value="{{ $location->id }}">
                        <div class="row mb-3">
                           <div class="col-sm-3">
                              <h6 class="mb-0">Region</h6>
                           </div>
                           <div class="form-group col-sm-9 text-secondary">
                              <select name="region_id" class="form-select mb-3" aria-label="Default select example">
                                 <option value="">Open this select menu</option>
                                 @foreach($region as $item)
                                 <option value="{{ $item->id }}" {{ $item->id == $location->region_id ? 'selected' : '' }}>{{ $item->region_name }}</option>
                                 @endforeach
                              </select>
                           </div>
                        </div>
                        <div class="row mb-3">
                           <div class="col-sm-3">
                              <h6 class="mb-0">Institution</h6>
                           </div>
                           <div class="form-group col-sm-9 text-secondary">
                              <select name="district_id" class="form-select mb-3" aria-label="Default select example">
                                 <option value="">Select Institution</option>
                                 @foreach($district as $item)
                                 <option value="{{ $item->id }}" {{ $item->id == $location->district_id ? 'selected' : '' }}>{{ $item->district_name }}</option>
                                 @endforeach
                              </select>
                           </div>
                        </div>
                        <div class="row mb-3">
                           <div class="col-sm-3">
                              <h6 class="mb-0">Location (Non-Student)</h6>
                           </div>
                           <div class="form-group col-sm-9 text-secondary">
                              <input type="text" name="location_name" class="form-control" value="{{ $location->location_name }}" />
                           </div>
                        </div>
                        <div class="row">
                           <div class="col-sm-3"></div>
                           <div class="col-sm-9 text-secondary">
                              <input type="submit" class="btn btn-primary px-4" value="Save Changes" />
                           </div>
                        </div>
                  </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<script type="text/javascript">
   $(document).ready(function (){
       $('#myForm').validate({
           rules: {
               region_id: {
                   required : true,
               },
               district_id: {
                   required : true,
               },
               location_name: {
                   required : true,
               }, 
           },
           messages :{
               region_id: {
                   required : 'Please Select Region',
               },
               district_id: {
                   required : 'Please Select Institution',
               },
               location_name: {
                   required : 'Please Enter Location Name',
               },
           },
           errorElement : 'span', 
           errorPlacement: function (error,element) {
               error.addClass('invalid-feedback');
               element.closest('.form-group').append(error);
           },
           highlight : function(element, errorClass, validClass){
               $(element).addClass('is-invalid');
           },
           unhighlight : function(element, errorClass, validClass){
               $(element).removeClass('is-invalid');
           },
       });
   });
</script>
<script type="text/javascript">
    $(document).ready(function(){
        $('select[name="region_id"]').on('change', function(){
            var region_id = $(this).val();
            if (region_id) {
                $.ajax({
                    url: "{{ url('/admin/institution/ajax') }}/"+region_id,
                    type: "GET",
                    dataType:"json",
                    success:function(data){
                        $('select[name="district_id"]').html('<option value="">Select Institution</option>');
                        $.each(data, function(key, value){
                            $('select[name="district_id"]').append('<option value="'+ value.id + '">' + value.district_name + '</option>');
                        });
                    },
                });
            } else {
                $('select[name="district_id"]').html('<option value="">Select Institution</option>');
            }
        });
    });
</script>
@endsection