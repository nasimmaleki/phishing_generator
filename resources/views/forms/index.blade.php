@extends ('dashboard.template')

@section('libraries')

    <script src="/libs/adminLTE/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="/libs/adminLTE/plugins/datatables/dataTables.bootstrap.min.js"></script>

@stop

@section('CSS')

    <link rel="stylesheet" href="/libs/adminLTE/plugins/datatables/dataTables.bootstrap.css">
    {{--<link rel="stylesheet" href="/libs/adminLTE/plugins/datatables/jquery.dataTables.min.css">--}}

@stop


@section('content')

    <div class="row">
        <div class="col-xs-12">

            <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Contents</h3>
                    @if(isset($routeName))
                    <div class="box-tools pull-right">
                        <a class="btn btn-success btn-sm" href="{{ route("$routeName.create") }}">
                            <i class="fa fa-plus"></i>
                        </a>
                    </div>
                    @endif
                </div><!-- /.box-header -->

                <div class="box-body">

                    @yield('controls')

                </div>

            </div>

        </div>
    </div>

@stop

@section('footer')

@stop

