@extends('admin_layouts.maindashboard')
@section('content')
<div class="content-wrapper text-sm" style="min-height: 1345.6px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-3 mt-3 ">
          <div class="col-sm-6">
            <h1>ዜና</h1>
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
                    <a class="nav-link active" href=""><i class="fa fa-plus mr-2"></i>ዜናዎችን ለማደስ</a>
                  </li>
                    <li class="nav-item border-none">
                    <a class="nav-link" href="{{ route('blogs.index') }}"><i class="fa fa-list mr-2"></i>ሁሉም ዜናዎች</a>
                  </li>
                </ul>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="POST" action="{{ route('blogs.update',$blog->id) }}" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label for="title">የዜናው ርዕስ</label>
                        <input type="text"
                        class="form-control form-control-blog border"
                        name="title"
                        value="{{ $blog->title }}"
                        placeholder="blog title">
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
                        <textarea name="description" class="form-control" id="" cols="30" rows="10">
                            {{ $blog->description }}
                        </textarea>
                    </div>
                      @error('description')
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>
                    <div class="col-sm-6">
                        <!-- textarea -->
                        <div class="form-group">
                          <label>Video</label>
                          <input type="file" name="video" class="form-control border">
                        </div>
                        @error('video')
                          <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <div class="pt-3">
                            <div class="row">
                              <img src="{{ asset('/storage/blogs/'.$blog['video']) }}" style="width:80px; height:40px" class=" rounded" alt="">
                            </div>
                         </div>
                    </div>
                    <div class="col-sm-6">
                        <!-- textarea -->
                        <div class="form-group">
                          <label>ፎቶ</label>
                          <input type="file" name="image" class="form-control border">
                        </div>
                        @error('image')
                          <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <div class="pt-3">
                            <div class="row">
                              <img src="{{ asset('/storage/blogs/'.$blog['image']) }}" style="width:80px; height:40px" class=" rounded" alt="">
                            </div>
                         </div>
                    </div>
                    <br>
                  <div class="form-group footer">
                    <button type="submit" class="btn bg-primary">ዜናዎችን ማደስ</button>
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
