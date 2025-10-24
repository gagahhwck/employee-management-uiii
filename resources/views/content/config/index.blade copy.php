@extends('layouts.layoutMaster')

@section('title', lang('Attendance Config'))
@section('vendor-script')

@endsection

@section('vendor-style')
<script src="{{ url('/assets/vendor/libs/leaflet') }}/libs/leaflet-src.js"></script>
<link rel="stylesheet" href="{{ url('/assets/vendor/libs/leaflet') }}/libs/leaflet.css"/>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/Leaflet.draw.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/Leaflet.Draw.Event.js"></script>
<link rel="stylesheet" href="{{ url('/assets/vendor/libs/leaflet') }}/src/leaflet.draw.css"/>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/Toolbar.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/Tooltip.js"></script>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/GeometryUtil.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/LatLngUtil.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/LineUtil.Intersect.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/Polygon.Intersect.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/Polyline.Intersect.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/TouchEvents.js"></script>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/DrawToolbar.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.Feature.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.SimpleShape.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.Polyline.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.Marker.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.Circle.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.CircleMarker.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.Polygon.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.Rectangle.js"></script>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/EditToolbar.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/EditToolbar.Edit.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/EditToolbar.Delete.js"></script>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/Control.Draw.js"></script>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/Edit.Poly.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/Edit.SimpleShape.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/Edit.Rectangle.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/Edit.Marker.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/Edit.CircleMarker.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/Edit.Circle.js"></script>
<link rel="stylesheet" href="{{ url('/assets/vendor/libs/leaflet') }}/src/locate/L.Control.Locate.min.css" />
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/locate/L.Control.Locate.min.js" charset="utf-8"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/leaflet.ajax.js" charset="utf-8"></script>

<link rel="stylesheet" href="{{ url('/assets/vendor/libs/leaflet') }}/src/search/leaflet-search.css" />
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/search/leaflet-search.js" charset="utf-8"></script>
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    let location = JSON.parse($("#coordinates").val() == '' ? null : $("#coordinates").val());
        let map = new L.Map('map', { center: [-6.388551, 106.861918], zoom: 16, maxZoom: 20, zoomControl: true }),
        baselayer = {
            'osm': L.tileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxNativeZoom: 18, maxZoom: 20, attribution: '&copy; <a href="http://openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }),
            "google-satelit": L.tileLayer('http://www.google.cn/maps/vt?lyrs=s@189&gl=cn&x={x}&y={y}&z={z}', {
                maxNativeZoom: 18, maxZoom: 20, attribution: 'google-satelit'
            }),
            "google-hybrid": L.tileLayer('http://mt0.google.com/vt/lyrs=y&hl=en&x={x}&y={y}&z={z}', {
                maxNativeZoom: 18, maxZoom: 20, attribution: 'google-hybrid'
            }).addTo(map)
        },
        overlayer = {}, layerGroup = [], coordinates = [], drawnItems = L.featureGroup().addTo(map);

        L.control.layers(baselayer, overlayer, { position: 'bottomleft' }).addTo(map);
        L.control.locate({
            position: "bottomright"
        }).addTo(map);

        self.drawControlEdit = new L.Control.Draw({
            edit: {
                featureGroup: drawnItems,
                edit: true
            },
            draw: false
        });

        var polygon = L.polygon(location, {color: 'yellow'});
        map.fitBounds(polygon.getBounds());
        drawnItems.addLayer(polygon);
        map.addControl(drawControlEdit);

        map.on('draw:created', function(e) {
            var type = e.layerType,
                layer = e.layer;
            self.drawControlFull.remove();
            self.drawControlEdit.addTo(map);
            drawnItems.addLayer(layer);
            coordinates = layer.getLatLngs()[0];
            $("#coordinates").val(JSON.stringify(coordinates).replaceAll('{"lat":','[').replaceAll('"lng":','').replaceAll('}',']'));
        });

        map.on('draw:edited', function(e) {
            var layers = e.layers;
            layers.eachLayer(function(layer) {
                coordinates = layer.getLatLngs()[0];
                $("#coordinates").val(JSON.stringify(coordinates).replaceAll('{"lat":','[').replaceAll('"lng":','').replaceAll('}',']'));
            });
        });

        map.on('draw:deleted', function (e) {
            map.removeControl(drawControlFull);
            map.removeControl(drawControlEdit);
            drawnItems.clearLayers()
            let drawControl = {
                draw: {
                    polyline: false,
                    polygon: true,
                    rectangle: false,
                    circle: false,
                    marker: false,
                    circlemarker: false,
                },
            }
            self.drawControlFull = new L.Control.Draw(drawControl);
            map.addControl(drawControlFull);
            $("#coordinates").val('');
        });

        $('#add-config').click(function(){
            $('#configModal').modal('show');
            $('#configLabel').text('Add Config');
        });
    });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0)">{{ lang('Employee Attendance') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('attendance.reset-device') }}">{{ lang('Attendance Config') }}</a>
    </li>
  </ol>
</nav>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Attendance Config') }}
      </h5>
    </div>
    <div>
      <div class="input-group">
        <input type="text" name="q" id="q" class="form-control" placeholder="{{ lang('Search') }}">
        <button class="btn btn-primary" id="add-config"><i class="fa-solid fa-plus"></i></button>
      </div>
    </div>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>{{ lang('Employee') }}</th>
          <th>{{ lang('Check In') }}</th>
          <th>{{ lang('Check Out') }}</th>
          <th>{{ lang('Day') }}</th>
          <th>{{ lang('Start Break Time') }}</th>
          <th>{{ lang('End Break Time') }}</th>
          <th>{{ lang('Daily meal compensation') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($settings as $setting)
        <tr>
          <td>{{ $setting->user->mapping_employee_user->employee->fullname ?? '-' }}</td>
          <td>{{ date('H:i',strtotime($setting->check_in)) }}</td>
          <td>{{ date('H:i',strtotime($setting->check_out)) }}</td>
          <td>{{ $setting->day ?? '' }}</td>
          <td>{{ date('H:i',strtotime($setting->break_time_start)) }}</td>
          <td>{{ date('H:i',strtotime($setting->break_time_end)) }}</td>
          <td>{{ number_format($setting->food_money) }}</td>
          <td>
            <button class="btn px-1 edit-config"><i class="text-warning fa-solid fa-pen-to-square"></i></button>
            <button class="btn delete-config"><i class="text-danger fa-solid fa-trash"></i></button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
    {{-- <form action=" {{ api_url('sipres', '/setting-present') }} " method="post" enctype="multipart/form-data">
      @csrf
      <div class="row mb-3">
        <label class="col-sm-2 col-form-label" for="basic-default-name">{{ lang('Check In') }}</label>
        <div class="col-sm-10">
          <input type="time" class="form-control" id="check_in" name="check_in" value="{{ date('H:i',strtotime($setting->check_in)) }}">
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-2 col-form-label" for="basic-default-name">{{ lang('Check Out') }}</label>
        <div class="col-sm-10">
          <input type="time" class="form-control" id="check_out" name="check_out" value="{{ date('H:i',strtotime($setting->check_out)) }}">
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-2 col-form-label" for="basic-default-name">{{ lang('Location') }}</label>
        <div class="col-sm-10">
          <input type="hidden" name="coordinates" id="coordinates" value="{{ $setting->coordinates }}">
          <div class="mt-2" id="map" name="map" style="width: 100%; height: 400px;"></div>
        </div>
      </div>
      <div class="card-footer text-end">
        <a href="{{ route('attendance.my-leave') }}" class="btn btn-secondary">{{ lang('Back') }}</a>
        <button type="submit" class="btn btn-primary btn-block">{{ lang('Submit') }}</button>
      </div>
    </form> --}}
  </div>
</div>

<div class="modal fade" id="configModal" tabindex="-1" aria-labelledby="configModalLabel" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <form id="form-config" action="{{ api_url('sipres', 'setting-present') }}" method="post">
              @csrf
              <div class="modal-header">
                  <h5 class="modal-title" id="configLabel"></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                  <div class="mb-3">
                      <label for="activity">{{ lang('Activity') }} <span class="text-danger">*</span></label>
                      <input type="text" name="activity" id="activity" class="form-control"
                          placeholder="Entry Activity" autocomplete="off">
                      <span class="invalid-feedback"></span>
                  </div>
                  <div class="mb-3">
                      <label for="volume">{{ lang('Volume') }}</label>
                      <input type="text" name="volume" id="volume" class="form-control"
                          placeholder="Entry Volume" autocomplete="off">
                      <span class="invalid-feedback"></span>
                  </div>
                  <div class="mb-3">
                      <label for="attachment">{{ lang('Attachment') }}</label>
                      <div class="input-group">
                          <input accept=".pdf,.jpg,.jpeg,.png" type="file" name="attachment" id="attachment"
                              class="form-control">
                          <a href="#" id="attachment-preview" class="d-none btn btn-label-primary"
                              data-fancybox><i class="fas fa-circle-info"></i></a>
                      </div>
                      <span class="text-danger" id="invalid-attachment"></span>
                  </div>
                  <div class="mb-3">
                      <label for="description">{{ lang('Description') }}</label>
                      <textarea name="description" id="description" class="form-control" placeholder="Entry Description"
                          autocomplete="off"></textarea>
                      <span class="invalid-feedback"></span>
                  </div>
              </div>
              <div class="modal-footer">
                  <button type="submit" class="btn btn-primary" id="btn-save-activity">{{ lang('Save') }}</button>
                  <button type="reset" class="btn btn-secondary"
                      data-bs-dismiss="modal">{{ lang('Close') }}</button>
              </div>
          </form>
      </div>
  </div>
</div>
@endsection
