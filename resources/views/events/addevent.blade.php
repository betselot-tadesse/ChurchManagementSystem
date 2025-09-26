@extends('admin_layouts.maindashboard')
@section('content')
<div class="content-wrapper text-sm" style="min-height: 1345.6px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-3 mt-3 ">
          <div class="col-sm-6">
            <h1>በዓላት</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Events Managements</a></li>
              <li class="breadcrumb-item active">Add Events</li>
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
                    <a class="nav-link active"><i class="fa fa-plus mr-2"></i>በዓላቶች ለመጨመር</a>
                  </li>
                    <li class="nav-item border-none">
                    <a class="nav-link" href="{{ route('events.index') }}"><i class="fa fa-list mr-2"></i>ሁሉም በዓላቶች</a>
                  </li>
                </ul>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data">
                  @csrf
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label for="title">በዓሉ ስም</label>
                        <input type="text"
                        class="form-control form-control-events border"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="events title">
                        @error('title')
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                      </div>

                    </div>
                  </div>
                    <div class="col-sm-6">
                        <!-- textarea -->
                        <div class="form-group">
                            <label>ማብራሪያ</label>
                        <textarea name="description" class="form-control" id="" cols="30" rows="10"></textarea>
                    </div>
                      @error('description')
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                          <label for="start_date">በዓሉ ሚጀመርበት ቀን</label>
                          <input type="date"
                          class="form-control form-control-events border"
                          name="start_date"
                          value="{{ old('start_date') }}"
                          placeholder="events start_date">
                          @error('start_date')
                          <span class="text-danger">{{ $message }}</span>
                        @enderror
                        </div>
                      </div>
                      <div class="col-sm-6">
                        <div class="form-group">
                          <label for="end_date">በዓሉ የሚያልቅበት ቀን</label>
                          <input type="date"
                          class="form-control form-control-events border"
                          name="end_date"
                          value="{{ old('end_date') }}"
                          placeholder="events end_date">
                          @error('end_date')
                          <span class="text-danger">{{ $message }}</span>
                        @enderror
                        </div>
                      </div>
                      <div class="col-sm-6">
                        <div class="form-group">
                          <label for="start_time">በዓሉ ሚጀመርበት ሰዓት</label>
                          <input type="text"
                          class="form-control form-control-events border"
                          name="start_time"
                          value="{{ old('start_time') }}"
                          placeholder="events start_time">
                          @error('start_time')
                          <span class="text-danger">{{ $message }}</span>
                        @enderror
                        </div>

                      </div>

                      <div class="col-sm-6">
                        <div class="form-group">
                          <label for="end_time">በዓሉ የሚያልቅብት ሰዓት</label>
                          <input type="text"
                          class="form-control form-control-events border"
                          name="end_time"
                          value="{{ old('end_time') }}"
                          placeholder="events end_time">
                          @error('end_time')
                          <span class="text-danger">{{ $message }}</span>
                        @enderror
                        </div>
                      </div>
                  <div class="form-group footer">
                    <button type="submit" class="btn bg-primary">በአላትን ለመጨመር</button>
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
