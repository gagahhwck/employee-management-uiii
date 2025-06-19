@extends('layouts.layoutMaster')

@section('title', lang('Attendance Config').' '.lang('Create'))
@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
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
    $('#employee').select2(data_select2({
        placeholder: 'Select',
        url: apiUrl + '/employees?include=mapping_employee_user.user&active_status=1',
        callback: (response) => response.data.map(function(item) {
          return {
            id: item.mapping_employee_user.user.username,
            text: item.fullname,
          }
        })
      }));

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

        ajax_submit('#form-config', (response) => window.location.href = baseUrl + '/pengaturan');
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
    <li class="breadcrumb-item">
      <a href="{{ route('attendance.configuration') }}">{{ lang('Attendance Config') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('attendance.configuration.edit', $setting->id) }}">{{ lang('Edit') }}</a>
    </li>
  </ol>
</nav>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Attendance Config').' '.lang('Edit') }}
      </h5>
    </div>
  </div>
  <form id="form-config" action="{{ api_url('setting-present') }}" method="post">
  <div class="card-body table-responsive">
      @csrf
      <div class="row">
        <div class="mb-2 col-sm-12">
            <label for="employee">{{ lang('Employee') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="user_id" id="employee">
              @if ($setting->user_id)
                <option value="{{ $setting->user->username }}" selected>{{ $setting->user->mapping_employee_user->employee->fullname }}</option>
              @endif
            </select>
        </div>
        <div class="mb-2 col-sm-6">
          <label for="day">{{ lang('Day') }} <span class="text-danger">*</span></label>
          <select class="form-select" name="day" id="day">
            <option value="1" {{ $setting->day == 1 ? 'selected' : '' }}>Monday</option>
            <option value="2" {{ $setting->day == 2 ? 'selected' : '' }}>Tuesday</option>
            <option value="3" {{ $setting->day == 3 ? 'selected' : '' }}>Wednesday</option>
            <option value="4" {{ $setting->day == 4 ? 'selected' : '' }}>Thursday</option>
            <option value="5" {{ $setting->day == 5 ? 'selected' : '' }}>Friday</option>
            <option value="6" {{ $setting->day == 6 ? 'selected' : '' }}>Saturday</option>
            <option value="7" {{ $setting->day == 7 ? 'selected' : '' }}>Sunday</option>
          </select>
        </div>
        <div class="mb-2 col-sm-6">
          <label for="food-money">{{ lang('Daily Allowance') }} <span class="text-danger">*</span></label>
            <input type="text" name="food_money" id="food-money" class="form-control" value="{{ number_format($setting->food_money, 0, '.', '') }}">
        </div>
        <div class="mb-2 col-sm-6">
            <label for="check-in">{{ lang('Check In') }} <span class="text-danger">*</span></label>
            <div class="input-group">
                <input type="time" class="form-control" name="start_check_in" value="{{ date('H:i',strtotime($setting->start_check_in)) }}">
                <span class="input-group-text">To</span>
                <input type="time" class="form-control" name="end_check_in" value="{{ date('H:i',strtotime($setting->end_check_in)) }}">
            </div>
            <span class="invalid-feedback"></span>
        </div>
        <div class="mb-2 col-sm-6">
            <label for="check-out">{{ lang('Check Out') }} <span class="text-danger">*</span></label>
            <div class="input-group">
                <input type="time" class="form-control" name="start_check_out" value="{{ date('H:i',strtotime($setting->start_check_out)) }}">
                <span class="input-group-text">To</span>
                <input type="time" class="form-control" name="end_check_out" value="{{ date('H:i',strtotime($setting->start_check_out)) }}">
            </div>
            <span class="invalid-feedback"></span>
        </div>
        <div class="mb-2 col-sm-6">
          <label for="break-time-start">{{ lang('Start Break') }} <span class="text-danger">*</span></label>
          <input type="time" name="break_time_start" id="break-time-start" class="form-control" value="{{ date('H:i',strtotime($setting->break_time_start)) }}">
        </div>
        <div class="mb-2 col-sm-6">
          <label for="break-time-end">{{ lang('end Break') }} <span class="text-danger">*</span></label>
          <input type="time" name="break_time_end" id="break-time-end" class="form-control" value="{{ date('H:i',strtotime($setting->break_time_end)) }}">
        </div>
        <div class="mb-2 col-sm-12">
          <label for="is_wfa">{{ lang('Type System Work') }} <span class="text-danger">*</span></label>
          <select class="form-select" name="is_wfa">
            <option value="">{{ lang('Select') }}</option>
            <option value="0" {{ $setting->is_wfa == '0' ? 'selected' : '' }}>{{ lang('Work Form Office') }}</option>
            <option value="1" {{ $setting->is_wfa == '1' ? 'selected' : '' }}>{{ lang('Work From Anywere') }}</option>
          </select>
        </div>
        <div class="mb-2 col-sm-12">
          <label for="check-in">{{ lang('Location') }} <span class="text-danger">*</span></label>
          <input type="hidden" name="coordinates" id="coordinates" value="{{ $setting->coordinates }}">
          <div class="mt-2" id="map" name="map" style="width: 100%; height: 400px;"></div>
        </div>
      </div>
    </div>
    <div class="card-footer text-end">
      <button type="submit" class="btn btn-warning">{{ lang('Update') }}</button>
      <a class="btn btn-secondary" href="{{ route('attendance.configuration') }}">{{ lang('Back') }}</a>
    </div>
  </form>
</div>
@endsection
