@extends('admin_layouts.maindashboard')
@section('content')
<div class="content-wrapper text-sm" style="min-height: 1345.6px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-3 mt-3 ">
          <div class="col-sm-6">
            <h1>አላማ</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Alama Managements</a></li>
              <li class="breadcrumb-item active">Add Alama</li>
            </ol>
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
          <div class="col-md-6">

            <!-- general form elements disabled -->
            <div class="card   bg-white">
              <div class="card-header">
                <ul class="nav nav-tabs align-items-end card-header-tabs w-100">
                  <li class="nav-item">
                    <a class="nav-link active" href=""><i class="fa fa-plus mr-2"></i>አላማ ለማደስ</a>
                  </li>
                    <li class="nav-item border-none">
                    <a class="nav-link" href="{{ route('alama.index') }}"><i class="fa fa-list mr-2"></i>ሁሉም አላማዎች</a>
                  </li>
                </ul>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="POST" action="{{ route('alama.update',$alama->id) }}" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')
                <div class="col-sm-6">
                    </div>
                        <div class="col-sm-6">
                        <div class="form-group">
                        <label>አላማ</label>
                        <textarea name="description" class="form-control" id="" cols="30" rows="10">
                            {{ $alama->description }}
                        </textarea>
                        </div>
                        @error('Alama')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                        </div>
                  <div class="form-group footer">
                    <button type="submit" class="btn bg-primary">አላማ ለማደስ </button>
                  </div>
                </form>
              </div>
              <!-- /.card-body -->
            </div>

          </div>

          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
@endsection
