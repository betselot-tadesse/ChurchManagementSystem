@extends('admin_layouts.maindashboard')
@section('content')
<div class="content-wrapper text-sm" style="min-height: 1345.6px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-3 mt-3 ">
          <div class="col-sm-6">
            <h1>ንሰሃ አባት</h1>
          </div>
         
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->

          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-10">

            <!-- general form elements disabled -->
            <div class="card   bg-white">
              <div class="card-header">
                <ul class="nav nav-tabs align-items-end card-header-tabs w-100">
                  <li class="nav-item">
                    <a class="nav-link active" href=""><i class="fa fa-plus mr-2"></i>ንሰሃ አባት ለመጨመር</a>
                  </li>
                    <li class="nav-item border-none">
                    <a class="nav-link" href="{{ route('nesha.index') }}"><i class="fa fa-list mr-2"></i>ሁሉም የንሰሃ አባት</a>
                  </li>
                </ul>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="POST" action="{{ route('nesha.update',$allnesha->id) }}" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label for="exampleInputPassword1"><span style="color:red">*</span> የንሰሃ አባት ስም</label>
                        <input type="text"
                        class="form-control form-control-Nesah abat border"
                        value="{{ $allnesha->name }}"
                        name="name"
                        placeholder="Nesah abat Name">
                        @error('name')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                          <label><span style="color:red"></span>ፎቶ</label>
                          <input type="file" name="image" class="form-control border">
                        </div>
                        @error('image')
                          <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <div class="pt-3">
                            <div class="row">
                              <img src="{{ asset('/storage/nesha/'.$allnesha['image']) }}" style="width:80px; height:40px" class=" rounded" alt="">
                            </div>
                         </div>
                      </div>
                  </div>
                  <div class="form-group footer">
                    <button type="submit" class="btn bg-primary">ንሰሃ አባት ለማደስ</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
@endsection
