@extends('admin.layout.app')
@section('title','Dashboard')
@section('content')
<section class="content">
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Dashboard</h1>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
      </div>
    <div class="container-fluid">
        <section class="content">
            <div class="container-fluid">
              <!-- Info boxes -->
              <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                  <div class="info-box">
                    <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-fw fa-bell"></i></span>

                    <div class="info-box-content">
                      <span class="info-box-text">Laporan Masuk</span>
                      <span class="info-box-number">
                         {{ $pengaduan->count() }}
                        <small></small>
                      </span>
                    </div>
                    <!-- /.info-box-content -->
                  </div>
                  <!-- /.info-box -->
                </div>
                <!-- /.col -->
                <div class="col-12 col-sm-6 col-md-3">
                  <div class="info-box mb-3">
                    <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-fw fa-spinner"></i></span>

                    <div class="info-box-content">
                      <span class="info-box-text">Sedang Diproses</span>
                      <span class="info-box-number">{{ $pengaduan->where('status','proses')->count() }}</span>
                    </div>
                    <!-- /.info-box-content -->
                  </div>
                  <!-- /.info-box -->
                </div>
                <!-- /.col -->

                <!-- fix for small devices only -->
                <div class="clearfix hidden-md-up"></div>

                <div class="col-12 col-sm-6 col-md-3">
                  <div class="info-box mb-3">
                    <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check"></i></span>

                    <div class="info-box-content">
                      <span class="info-box-text">Selesai</span>
                      <span class="info-box-number">{{ $pengaduan->where('status','selesai')->count() }}</span>
                    </div>
                    <!-- /.info-box-content -->
                  </div>
                  <!-- /.info-box -->
                </div>
                <!-- /.col -->
                <div class="col-12 col-sm-6 col-md-3">
                  <div class="info-box mb-3">
                    <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-user"></i></span>

                    <div class="info-box-content">
                      <span class="info-box-text">Admin</span>
                      <span class="info-box-number">{{ $user->where('level','administrator')->count() }}</span>
                    </div>
                    <!-- /.info-box-content -->
                  </div>
                  <!-- /.info-box -->
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->


              <!-- /.row -->

              <!-- Main row -->

              <!-- /.row -->
            </div><!--/. container-fluid -->
          </section>
      <!-- Info boxes -->

      <!-- /.row -->


      <!-- /.row -->

      <!-- Main row -->

      <!-- /.row -->
    </div>
    <div class="container-fluid ">
        <section class="content">
            <div class="container-fluid">
              <!-- Info boxes -->
              <div class="row justify-content-center">
                <div class="col-12 col-sm-6 col-md-3">
                  <div class="info-box">
                    <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-user-tie"></i></span>

                    <div class="info-box-content">
                      <span class="info-box-text">Petugas</span>
                      <span class="info-box-number">
                        {{ $user->where('level','petugas')->count() }}
                        <small></small>
                      </span>
                    </div>
                    <!-- /.info-box-content -->
                  </div>
                  <!-- /.info-box -->
                </div>
                <!-- /.col -->

                <!-- /.col -->

                <!-- fix for small devices only -->
                <div class="clearfix hidden-md-up"></div>


                <!-- /.col -->
                <div class="col-12 col-sm-6 col-md-3">
                  <div class="info-box mb-3">
                    <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-users"></i></span>

                    <div class="info-box-content">
                      <span class="info-box-text">Masyarakat </span>
                      <span class="info-box-number">{{ $user->where('level','masyarakat')->count() }}</span>
                    </div>
                    <!-- /.info-box-content -->
                  </div>
                  <!-- /.info-box -->
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->


              <!-- /.row -->

              <!-- Main row -->

              <!-- /.row -->
            </div><!--/. container-fluid -->
          </section>
      <!-- Info boxes -->

      <!-- /.row -->


      <!-- /.row -->

      <!-- Main row -->

      <!-- /.row -->
    </div><!--/. container-fluid -->
</section>
@endsection
