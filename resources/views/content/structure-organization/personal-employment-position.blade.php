@extends('layouts/layoutMaster')
@section('title', lang('Employee Position Data'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/orgChart/orgchart.css') }}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/orgChart/orgchart.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/orgChart/jquery-orgchart.js') }}"></script>
@endsection

@section('page-style')
<style>
  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .radius-10 {
    border-radius: 10px;
  }

  #chart-container {
      width: 100%;
      margin: 0 auto;
      width: 100%;
      height: 600px;
      overflow: auto;
      border: 1px solid #ccc;
      position: relative;
      background-color: white;
  }

  #chart-container .orgchart {
      min-width: 1200px;
      margin: 0 auto;
  }
</style>
@endsection

@section('page-script')
    <script>
      const agent = window.navigator.userAgent.toLowerCase();
      let isFireFox = agent.indexOf('firefox') > -1;
      let zoom = 1;
      let activeTab = '';

      function toggleZoom(event){
        const oc = this.orgchart;
        var $chart = oc.$chart;
        const maxWidh = $chart.outerWidth(true);
        const maxHeight = $chart.outerHeight(true);
        const digit = maxWidh.toString().length + 1
        switch (event) {
          case 'in': this.zoom = this.zoom + 0.2; break
          case 'out': this.zoom = this.zoom <= 0.01 ? 0.01 : this.zoom - 0.2; break
          default: this.zoom = 1; break
        }
        if (this.isFirefox) {
          if (event === 'out') {
            var e = new WheelEvent("wheel", { deltaY: 100 });
            document.getElementById('chart-container').dispatchEvent(e);
          }
          else if (event === 'in') {
            var e = new WheelEvent("wheel", { deltaY: -100 });
            document.getElementById('chart-container').dispatchEvent(e);
          }
          else if (event === 'fitToScreen') {
            var e = new WheelEvent("wheel", { deltaY: 100 });
            const iteration = digit + 1
            for (let index = 0; index < iteration; index++) {
              document.getElementById('chart-container').dispatchEvent(e);
            }
            var $container = $('#chart-container');
            $container.scrollLeft(($container[0].scrollWidth - $container.width()) / 2);
          } else {
            const tempTab = this.activeTab
            this.activeTab = ''
            setTimeout(() => {
              this.activeTab = tempTab
              this.selectTab(tempTab)
            }, 1);
          }
        } else {
          const divider = this.getDivider(digit)
          let fitToScreen = maxWidh / divider
          if (fitToScreen < 0.1) fitToScreen = fitToScreen + 0.05
          if (event === 'fitToScreen') {
            this.zoom = fitToScreen
            $('#chart-container').css('zoom', fitToScreen);
          } else {
            $('#chart-container').css('zoom', this.zoom);
          }
          if (this.zoom === 1) $('#chart-container').css('height', `100vh`);
          else $('#chart-container').css('height', `${maxHeight * (this.zoom + 2)}px`);
        }
      }

      $(document).ready(function() {
        let workLocationId = @json($personal->worklocationid);
        console.log(workLocationId);
        table_datatable('#table-position-history');

        $('.detail-position').click(function(){
          Swal.fire({
            title: 'Loading...',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading()
            },
          });
          $.ajax({
            url: apiUrl + '/54a1ed72613fe023c6d66921ee66844f/1/'+ $(this).data('employee_indentity')+'/'+ $(this).data('position_history_id'),
            type: 'GET',
            success: function(response){
              console.log(response);
              Swal.close();
              $('#detailPositionModal').modal('show');
              $('#nrp').val(response.data[0].employeeidentifynumber);
              $('#name').val(response.data[0].fullname);
              $('#position').val(response.data[0].positionname);
              $('#parent').val(response.data[0].worklocationparentname);
              $('#work-location').val(response.data[0].worklocationname);
              $('#start-date').val(new Date(response.data[0].positionstartdate).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }));
            }
          })
          $.ajax({
            url: apiUrl + '/adeed74755a2e3adb6589e6c96e656d2/0/'+$(this).data('position_history_id')+'/0/'+$(this).data('employee_indentity'),
            type: 'GET',
            success: function(response){
              if (response.data.length > 0) {
                $('.sk-content').attr('src', response.data[0].docurl + '#toolbar=0&navpanes=0&scrollbar=0');
                $('.sk-content').removeClass('d-none');
                $('.no-data-doc').addClass('d-none');
              } else {
                $('.sk-content').addClass('d-none');
                $('.no-data-doc').removeClass('d-none');
              }
            }
          })
        });

        // chart
        $.ajax({
          url: apiUrl + '/247a9c57113f039acd903eb378360f39/' + workLocationId,
          type: 'GET',
          dataType: 'json',
          success: function(response){
            let datasource  = response.data[0];
            $('#chart-container').orgchart({
              'pan': true,
              'zoom': true,
              'zoominLimit': isFireFox ? 7 : undefined,
              'zoomoutLimit': isFireFox ? 0.5 : undefined,
              'data': datasource,
              'depth': 999,
              'nodeContent': 'name',
              'nodeID': 'employeeidentitynumber',
              'createNode': function ($node, data) {
                  if (data.image) {
                      $node.find('.title').before(`<img src="${data.image}" style="width:60px;height:60px;border-radius:50%;margin: 5px auto; object-fit: cover; object-position: top;" />`);
                  } else {
                      $node.find('.title').before(`<img src="https://sso.uiii.ac.id/storage/noavatar.png" style="width:60px;height:60px;border-radius:50%;margin: 5px auto; object-fit: cover; object-position: top;" />`);
                  }
                  if (data.title) {
                      $node.find('.title').html(data.title);
                  }
                  if (data.leveloffset) {
                      $node.css({
                        'margin-top': (data.leveloffset * 265) + 'px',
                        '--top': (-11 - data.leveloffset * 265) + 'px',
                        '--height': (9 + data.leveloffset * 265) + 'px',
                        '--top-cross-point': (-13 - data.leveloffset * 265) + 'px',
                        '--height-cross-point': (11 + data.leveloffset * 260) + 'px'
                      });
                  }
              }
            });
          },
          error: function(response){
            console.error('Failed to fetch org chart data', err);
          }
        })
      });

    </script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Employee Position Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div class="row">
      <div class="col-md-2 text-center align-content-around">
        <img src="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png'))}}" alt="{{ $personal->photo_url ? minio_url($personal->photo_url) : asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
      </div>
      <div class="col-md-6">
        <p class="fs-3 fw-bold mb-0">{{ ucwords($personal->fullname) }}</p>
        <p>{{ $personal->identify_number ?? 'No NRP yet'}}</p>
        <p>{{ $personal->positionname ?? lang('No Position yet') }}</p>
        <div class="d-inline-block mb-2">
          {{ $personal->employee_status ?? lang('No Employee Classification yet') }}
        </div>
        <p>
          @php
            $work_start_date = Carbon\Carbon::parse($personal->work_start_date)->diff(Carbon\Carbon::now());
            echo lang('PERIOD OF EMPLOYMENT').' '. (session('locale') == 'id' ? $work_start_date->y . ' TAHUN ' . $work_start_date->m . ' BULAN ' . $work_start_date->d . ' HARI' : $work_start_date->y . ' YEAR ' . $work_start_date->m . ' MONTH ' . $work_start_date->d . ' DAY')
          @endphp
        </p>
      </div>
    </div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#nav-positions">{{ lang('Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#nav-chart">{{ lang('Chart') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="nav-positions" role="tabpanel">
          <table class="table table-hover table-striped" id="table-position-history">
            <thead class="table-dark">
              <tr>
                <th>{{ lang('No') }}</th>
                <th>{{ lang('Position') }}</th>
                <th>{{ lang('Position Type') }}</th>
                <th>{{ lang('Work Location') }}</th>
                <th>{{ lang('Work Start Date') }}</th>
                <th>{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($response as $item)
              <tr>
                <td>{{ no($response, $loop) }}</td>
                <td>{{ $item->positionname }}</td>
                <td>{{ $item->positiontypename ?? '-' }}</td>
                <td>{{ $item->worklocationname }}</td>
                <td>{{ date('d M Y', strtotime($item->positionstartdate)) }} - {{ $item->positionenddate != null ? date('d M Y', strtotime($item->positionenddate)) : lang('Now') }}</td>
                <td>{!! $item->positionhistoryactivestatus == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                <td>
                  <button class="btn detail-position"
                  data-employee_indentity="{{ $item->employeeidentitynumber }}"
                  data-position_history_id="{{ $item->positionhistoryid }}"
                  data-position_id="{{ $item->positionid }}">
                    <i class="text-info fas fa-info-circle"></i>
                  </button>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="tab-pane fade" id="nav-chart" role="tabpanel">
          <div id="chart-container"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="detailPositionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Position Detail') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="card mb-3">
            <div class="card-header border-bottom pb-0 mb-3">
              <h5>{{ lang('Employee Data') }}</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('NRP') }}</label>
                    <input class="form-control" type="text" id="nrp" disabled>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Employee Name') }}</label>
                    <input class="form-control" type="text" id="name" disabled>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card mb-3">
            <div class="card-header border-bottom pb-0 mb-3">
              <h5>{{ lang('Position Data') }}</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Position') }}</label>
                    <input class="form-control" type="text" id="position" disabled>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Parent Structure') }}</label>
                    <input class="form-control" type="text" id="parent" disabled>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Work Location') }}</label>
                    <input class="form-control" type="text" id="work-location" disabled>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Work Start Date') }}</label>
                    <input class="form-control" type="text" id="start-date" disabled>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header border-bottom pb-0 mb-3">
              <h5>{{ lang('SK Data') }}</h5>
            </div>
            <div class="card-body text-center">
              <div class="embed-responsive embed-responsive-16by9">
                <iframe class="embed-responsive-item sk-content" src="" style="height:400px;width:100%;border:none;overflow:hidden;"></iframe>
              </div>
              <span class="no-data-doc d-none">{{ lang('No Data Available') }}</span>
            </div>
          </div>
        </div>
      </div>
  </div>
</div>
@endsection
